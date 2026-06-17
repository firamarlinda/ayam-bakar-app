// PostCSS config lokal — mencegah parent postcss.config.js (Tailwind v3) ikut dipakai.
// @tailwindcss/vite sudah handle Tailwind v4 secara internal, tidak perlu plugin di sini.
export default {
    plugins: {},
};
