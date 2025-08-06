/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./src/**/*.{vue,js,ts,jsx,tsx}",
    "./templates/**/*.php",
    "./*.php"
  ],
  theme: {
    extend: {
      colors: {
        'wp-blue': '#2271b1',
        'wp-blue-hover': '#135e96',
        'wp-gray': '#f6f7f7',
        'wp-gray-dark': '#50575e',
        'wp-border': '#c3c4c7',
        'wp-success': '#46b450',
        'wp-error': '#dc3232',
        'wp-warning': '#ffb900',
        'wp-info': '#00a0d2'
      },
      fontFamily: {
        'wp': ['-apple-system', 'BlinkMacSystemFont', '"Segoe UI"', 'Roboto', 'Oxygen-Sans', 'Ubuntu', 'Cantarell', '"Helvetica Neue"', 'sans-serif']
      }
    },
  },
  plugins: [],
} 