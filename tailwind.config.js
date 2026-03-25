/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ["./*.php", "./backend/**/*.php", "./assets/**/*.js"],
  theme: {
    extend: {
      fontFamily: {
        sans: ["DM Sans", "system-ui", "sans-serif"],
      },
    },
  },
  plugins: [],
};
