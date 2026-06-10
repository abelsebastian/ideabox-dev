const colors = require('tailwindcss/colors');

module.exports = {
  mode: 'jit',
  purge: {
    content: [
      './app/**/*.php',
        
        // File formats applicable to most projects
      
      './resources/**/*.js',
      './resources/**/*.blade.php',
      './storage/framework/views/*.php',
        
        //livewire tables
      './vendor/rappasoft/laravel-livewire-tables/resources/views/tailwind/**/*.blade.php',

      //filament forms
      './vendor/filament/**/*.blade.php', 

      //modal
      './vendor/wire-elements/modal/resources/views/*.blade.php',
      './vendor/wire-elements/modal/**/*.php',
    ],
    options: {
        defaultExtractor: (content) => content.match(/[^<>"'`\s]*[^<>"'`\s:]/g) || [],
        safeList: [/-active$/, /-enter$/, /-leave-to$/, /show$/, /.+max-w-\dxl/],
    },
  },
  darkMode: false, // or 'media' or 'class'
  theme: {
    fontFamily: {
      'sans': ['Inter', 'sans-serif', 'ui-sans-serif', 'system-ui', '-apple-system'],
    },
    extend: {
      colors: { 
        danger: colors.rose,
        primary: colors.blue,
      }, 
    },
  },
  
  variants: {
    extend: {},
  },
  plugins: [
    require('@tailwindcss/forms'), 
    require('@tailwindcss/typography'), 
  ],
}
