<?php

namespace core;

// Səhifələmə (pagination): neçə səhifə var, hansı sətirdən başlamaq lazımdır, linkləri qurur
class Pagination
{
    // Cəmi səhifə sayı
    public int $countPages;
    // Cari səhifə (1-dən başlayır)
    public int $currentPage;

    // Cəmi yazı sayı
    public int $total;
    // Bir səhifədə neçə yazı
    public int $perPage;

    // $page — ünvandakı ?page=
    public function __construct(int $total, int $perPage, int $page = 1)
    {
        $this->total = $total;
        $this->perPage = max(1, $perPage);
        $this->countPages = max(1, (int) ceil($total / $this->perPage));
        // Səhifə nömrəsi 1 ilə son səhifə arasında olmalıdır
        $this->currentPage = min(max(1, $page), $this->countPages);
    }

    // SQL LIMIT üçün başlanğıc: 3-cü səhifə, 3 yazı → 6
    public function getStart(): int
    {
        return ($this->currentPage - 1) * $this->perPage;
    }

    // Səhifənin linki: ünvandakı digər GET parametrləri (sort, q) qalır, yalnız page dəyişir
    protected function link(int $page): string
    {
        $params = $_GET;
        // .htaccess ünvanın yolunu da GET-ə yazır (məs. "campground/slug") — onu atırıq
        foreach ($params as $k => $v) {
            if ($v === '' && strpos($k, '/') !== false) unset($params[$k]);
        }
        unset($params['page']);
        if ($page > 1) $params['page'] = $page;
        // Cari səhifənin yolu (<base href> olsa da link düzgün yerə getsin): "/admin/review"
        $path = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
        $query = http_build_query($params);
        return $path . ($query !== '' ? '?' . $query : '');
    }

    // Bootstrap pagination HTML-i (bir səhifə varsa — heç nə)
    public function getHtml(): string
    {
        if ($this->countPages < 2) return '';

        $html = '<nav aria-label="Səhifələr"><ul class="pagination justify-content-center mt-4">';
        // Əvvəlki
        $html .= $this->item($this->currentPage - 1, '&laquo;', $this->currentPage === 1);
        for ($i = 1; $i <= $this->countPages; $i++) {
            $active = $i === $this->currentPage;
            $html .= '<li class="page-item' . ($active ? ' active' : '') . '">'
                . '<a class="page-link" href="' . h($this->link($i)) . '">' . $i . '</a></li>';
        }
        // Növbəti
        $html .= $this->item($this->currentPage + 1, '&raquo;', $this->currentPage === $this->countPages);
        return $html . '</ul></nav>';
    }

    // "Əvvəlki / Növbəti" düyməsi (lazım deyilsə — söndürülmüş)
    protected function item(int $page, string $text, bool $disabled): string
    {
        if ($disabled) {
            return '<li class="page-item disabled"><span class="page-link">' . $text . '</span></li>';
        }
        return '<li class="page-item"><a class="page-link" href="' . h($this->link($page)) . '">' . $text . '</a></li>';
    }
}
