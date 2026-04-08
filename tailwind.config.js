/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            colors: {
                bg: {
                    primary: "var(--color-bg-primary)",
                    "surface-1": "var(--color-bg-surface-1)",
                    "surface-2": "var(--color-bg-surface-2)",
                },
                accent: {
                    primary: "var(--color-accent-primary)",
                    secondary: "var(--color-accent-secondary)",
                    error: "var(--color-accent-error)",
                    success: "var(--color-accent-success)",
                },
                text: {
                    primary: "var(--color-text-primary)",
                    secondary: "var(--color-text-secondary)",
                    tertiary: "var(--color-text-tertiary)",
                    inverse: "var(--color-text-inverse)",
                },
                glass: {
                    bg: "var(--color-glass-bg)",
                    "bg-hover": "var(--color-glass-bg-hover)",
                    border: "var(--color-glass-border)",
                },
            },
        },
    },
    plugins: [],
};
