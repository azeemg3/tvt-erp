<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    /**
     * Default logo asset path (relative to the public root, matching how the
     * existing print templates reference images via URL::asset()).
     */
    const DEFAULT_LOGO = 'public/dist/img/company-logo.png';

    protected $table = 'companies';

    protected $guarded = [];

    /**
     * Cached instance of the active company profile for the current request.
     *
     * @var static|null
     */
    protected static $current = null;

    /**
     * Get the active (single) company profile.
     *
     * Falls back to a non-persisted instance (app name + default logo only) so
     * views/PDF templates keep rendering before the company setup is saved,
     * without printing contact details nobody entered.
     */
    public static function current(): self
    {
        if (static::$current instanceof self) {
            return static::$current;
        }

        $company = null;

        try {
            $company = static::query()->orderBy('id')->first();
        } catch (\Throwable $e) {
            // Table not migrated yet (e.g. during install/migrate) — use defaults.
            $company = null;
        }

        if (!$company) {
            $company = new static([
                'name' => config('app.name', 'Company'),
                'logo' => self::DEFAULT_LOGO,
            ]);
        }

        return static::$current = $company;
    }

    /**
     * Website URL with scheme for footer / print links.
     */
    public function getWebsiteUrlAttribute(): string
    {
        $website = trim((string) ($this->website ?? ''));
        if ($website === '') {
            return '';
        }
        if (!preg_match('#^https?://#i', $website)) {
            return 'https://' . $website;
        }

        return $website;
    }

    /**
     * Application / report version from business settings.
     */
    public function getAppVersionAttribute(): string
    {
        $version = trim((string) ($this->attributes['version'] ?? ''));

        return $version !== '' ? $version : '0.0.1';
    }

    /**
     * Standard copyright line used in app + report footers.
     */
    public function footerCopyrightHtml(bool $withLink = true): string
    {
        $name = e($this->name ?: config('app.name', 'Company'));
        $year = date('Y');
        if ($withLink && $this->website_url !== '') {
            $nameHtml = '<a href="' . e($this->website_url) . '">' . $name . '</a>';
        } else {
            $nameHtml = $name;
        }

        return 'Copyright &copy; ' . $year . ' ' . $nameHtml . '.';
    }

    /**
     * Clear the cached profile (call after updating the company settings).
     */
    public static function flushCurrent(): void
    {
        static::$current = null;
    }

    /**
     * Fully-qualified URL for the company logo, with a safe fallback so print
     * headers always render an image.
     */
    public function getLogoUrlAttribute(): string
    {
        $path = $this->logo !== null && $this->logo !== '' ? $this->logo : self::DEFAULT_LOGO;

        return asset($path);
    }

    /**
     * Logo source for dompdf templates: the local file, because dompdf cannot
     * reliably download the logo over HTTPS (e.g. self-signed certificates).
     * Falls back to the URL when the file is not on disk.
     */
    public function getLogoPdfSrcAttribute(): string
    {
        $path = $this->logo !== null && $this->logo !== '' ? $this->logo : self::DEFAULT_LOGO;

        foreach ([public_path(preg_replace('#^public/#', '', $path)), base_path($path)] as $file) {
            if (is_file($file)) {
                return $file;
            }
        }

        return $this->logo_url;
    }
}
