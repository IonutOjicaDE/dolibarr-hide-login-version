<?php
/**
 * Replace the secret below with your own long random value.
 * Do not publish your real production secret in a public repository.
 */
const IO_SECRET_SALT = 'CHANGE_ME_TO_A_LONG_RANDOM_SECRET';

/**
 * Start output buffering and rewrite the final HTML response
 * only for the Dolibarr login page.
 */
ob_start(function ($html) {
    // Ignore non-HTML responses
    if (!is_string($html) || stripos($html, '<html') === false) {
        return $html;
    }

    /**
     * Run only on the real login page.
     * This works because the custom login template contains
     * the login form with id="login".
     */
    $isLoginPage = stripos($html, '<form id="login"') !== false;

    if (!$isLoginPage) {
        return $html;
    }

    $versionSeed = '';

    /**
     * 1) Try to extract the first Dolibarr asset version from URLs like:
     *    ?version=22.0.4
     */
    if (preg_match('/(?:\?|&|&amp;)version=([0-9A-Za-z._-]+)/i', $html, $m)) {
        $versionSeed = $m[1];
    }

    /**
     * 2) Fallback: try to extract a textual version like:
     *    Dolibarr 22.0.4
     */
    if (
        $versionSeed === '' &&
        preg_match('/Dolibarr\s+([0-9]+\.[0-9]+\.[0-9]+(?:[-._A-Za-z0-9]+)?)/i', $html, $m)
    ) {
        $versionSeed = $m[1];
    }

    /**
     * 3) If a version was found, transform it into a non-reversible token.
     *    This keeps cache-busting behavior without exposing the real version.
     */
    if ($versionSeed !== '') {
        $token = substr(
            hash_hmac('sha256', $versionSeed . '|' . ($_SERVER['HTTP_HOST'] ?? ''), IO_SECRET_SALT),
            0,
            12
        );

        $html = preg_replace(
            '/([?&]|&amp;)version=[0-9A-Za-z._-]+/i',
            '$1v=' . $token,
            $html
        );
    }

    /**
     * 4) Remove visible textual occurrences like:
     *    Dolibarr 22.0.4
     */
    $html = preg_replace(
        '/Dolibarr\s+[0-9]+\.[0-9]+\.[0-9]+(?:[-._A-Za-z0-9]+)?/i',
        'Dolibarr',
        $html
    );

    return $html;
});