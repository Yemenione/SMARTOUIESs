/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  darkMode: 'class',
  theme: {
    extend: {
      fontFamily: {
        display: ['Inter', 'sans-serif'],
        sans: ['Inter', 'sans-serif'],
      },
      colors: {
        primary: '#135bec',
        'background-light': '#f6f6f8',
        'background-dark': '#101622',
        'background-alt': '#f8fafc',
        'accent-light': '#f0f7ff',
        navy: '#0f172a',
        'primary-light': '#e7effd',
        'border-subtle': '#eef0f5',
      },
      borderRadius: {
        lg: '0.5rem',
        xl: '0.75rem',
        full: '9999px',
      },
      boxShadow: {
        soft: '0 4px 20px -2px rgba(0, 0, 0, 0.05), 0 2px 10px -2px rgba(0, 0, 0, 0.03)',
        float: '0 20px 40px -15px rgba(19, 91, 236, 0.1)',
      },
    },
  },
  plugins: [],
}
