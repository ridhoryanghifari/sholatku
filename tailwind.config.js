module.exports = {
  content: [
    "./resources/views/**/*.blade.php",
    "./resources/js/**/*.js",
  ],
  theme: { extend: {} },
  plugins: [
    require('flowbite/plugin') // jika pakai flowbite
  ],
}
