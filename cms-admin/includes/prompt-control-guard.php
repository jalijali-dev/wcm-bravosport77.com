<?php
declare(strict_types=1);

/**
 * Shared guard for the Prompt Control module (WO-001).
 *
 * `services/PromptLoader.php` was never actually created in this codebase
 * (confirmed: zero git history for services/ or PromptLoader.php in
 * wcm1_version1, the tentakel this cms-admin was cloned from — this is a
 * pre-existing gap, not something introduced by the wcm1_version2 clone).
 * Every Prompt Control page needs this same "not available yet" fallback
 * instead of a raw file_exists()/die() that leaks a bare PHP string to the
 * browser. Centralized here so all 4 pages behave identically and there's
 * one place to update once PromptLoader.php actually exists.
 *
 * Usage — call this AFTER auth/role checks, BEFORE requiring PromptLoader:
 *
 *     require_once __DIR__ . '/../includes/prompt-control-guard.php';
 *     cms_prompt_control_require_available();
 *     require_once $promptLoaderPath;
 */

if (!function_exists('cms_prompt_loader_path')) {
    function cms_prompt_loader_path(): string
    {
        return dirname(__DIR__, 2) . '/services/PromptLoader.php';
    }
}

if (!function_exists('cms_prompt_control_available')) {
    function cms_prompt_control_available(): bool
    {
        return file_exists(cms_prompt_loader_path());
    }
}

if (!function_exists('cms_prompt_control_require_available')) {
    /**
     * If PromptLoader.php is missing, render a proper admin-panel-styled
     * "feature not available" page — reusing the FULL standard page shell
     * (header/sidebar/navbar/breadcrumb/alerts/footer, content wrapped in
     * <section class="admin-stack"> same as every other admin page) so the
     * sidebar stays visible, the breadcrumb links back to Dashboard
     * correctly, and layout doesn't break — instead of a raw die() string.
     * If PromptLoader.php IS available, this is a no-op and the calling
     * page continues normally.
     */
    function cms_prompt_control_require_available(): void
    {
        if (cms_prompt_control_available()) {
            return;
        }

        $pageTitle  = 'Prompt Control';
        $currentNav = 'prompt-control';
        $breadcrumbs = [
            ['label' => 'Dashboard', 'href' => cms_dashboard_href()],
            ['label' => 'Prompt Control', 'href' => ''],
        ];

        require dirname(__DIR__) . '/includes/header.php';
        require dirname(__DIR__) . '/includes/sidebar.php';
        require dirname(__DIR__) . '/includes/navbar.php';
        require dirname(__DIR__) . '/includes/breadcrumb.php';
        require dirname(__DIR__) . '/includes/alerts.php';
        ?>
        <section class="admin-stack">
            <div style="background:rgba(139,92,246,0.08);border:1px solid rgba(139,92,246,0.25);border-radius:14px;padding:28px 24px;text-align:center;">
                <h2 style="margin:0 0 10px;font-size:20px;font-weight:800;">Fitur Belum Tersedia</h2>
                <p style="margin:0;font-size:14px;line-height:1.7;color:var(--navlink-color, #b7bacb);max-width:720px;margin-left:auto;margin-right:auto;">
                    Modul Prompt Control belum ter-install di environment ini
                    (<code>services/PromptLoader.php</code> tidak ditemukan). Jalankan
                    installer/migration untuk mengaktifkannya.
                </p>
            </div>
        </section>
        <?php
        require dirname(__DIR__) . '/includes/footer.php';
        exit;
    }
}
