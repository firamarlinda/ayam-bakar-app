<?php

namespace App\Services;

/**
 * SeoService - Generate SEO meta tags per halaman.
 *
 * Diinstansiasi di Controller dan dipassing ke view sebagai variabel $seo.
 */
class SeoService
{
    private const SITE_NAME         = 'Ayam Bakarin!';
    private const DEFAULT_TITLE     = 'Ayam Bakarin! — Rasa Bos, Harga Anak Kos!';
    private const DEFAULT_DESC      = 'Rasa Bos, Harga Anak Kos! Ayam bakar lezat dengan bumbu meresap, nasi pulen, dan sambal nikmat. Menu mahasiswa yang bikin nagih!';
    private const DEFAULT_OG_IMAGE  = '/images/og-image-default.jpeg';

    private string  $title;
    private string  $description;
    private string  $ogImage;
    private string  $ogType;
    private ?string $ogUrl;

    public function __construct()
    {
        $this->title       = self::DEFAULT_TITLE;
        $this->description = self::DEFAULT_DESC;
        $this->ogImage     = asset(self::DEFAULT_OG_IMAGE);
        $this->ogType      = 'website';
        $this->ogUrl       = url()->current();
    }

    /**
     * Set semua SEO sekaligus.
     */
    public function set(
        ?string $title       = null,
        ?string $description = null,
        ?string $ogImage     = null,
        string  $ogType      = 'website',
        ?string $ogUrl       = null,
    ): static {
        if ($title) {
            $this->title = $title . ' | ' . self::SITE_NAME;
        }

        if ($description) {
            $this->description = $description;
        }

        if ($ogImage) {
            // Jika sudah full URL, pakai langsung; jika path, resolve ke asset
            $this->ogImage = str_starts_with($ogImage, 'http')
                ? $ogImage
                : asset($ogImage);
        }

        $this->ogType = $ogType;
        $this->ogUrl  = $ogUrl ?? url()->current();

        return $this;
    }

    public function getTitle(): string       { return $this->title; }
    public function getDescription(): string { return $this->description; }
    public function getOgImage(): string     { return $this->ogImage; }
    public function getOgType(): string      { return $this->ogType; }
    public function getOgUrl(): string       { return $this->ogUrl ?? url()->current(); }
    public function getSiteName(): string    { return self::SITE_NAME; }
}
