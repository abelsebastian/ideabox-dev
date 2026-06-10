<div class="relative flex items-center w-full h-16 px-4 bg-white shadow flex-0 md:px-6 z-49 print:hidden">
  <button class="flex items-center justify-center w-10 h-10 transition rounded-full md:hidden hover:bg-gray-50 ham-button">
    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-menu-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
      <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
      <line x1="4" y1="6" x2="20" y2="6"></line>
      <line x1="4" y1="12" x2="20" y2="12"></line>
      <line x1="4" y1="18" x2="20" y2="18"></line>
   </svg>
  </button>
  <div class="flex items-center pl-2 ml-auto space-x-0.5 sm:space-x-2">

    <div class="relative">
      <div class="flex items-center space-x-0.5 sm:space-x-2 user cursor-pointer user-menu-button">
        <div class="flex items-center justify-center w-12 h-12 text-gray-600 bg-gray-100 border-2 border-white rounded-full">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-user" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
            <circle cx="12" cy="7" r="4"></circle>
            <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"></path>
          </svg>
        </div>
        <div class="flex flex-col">
          <div class="text-sm font-medium leading-normal">{{auth()->user()->name}}</div>
          <div class="text-xs text-secondary">{{auth()->user()->role->name}}</div>
        </div>
      </div>
      <div class="absolute right-0 hidden w-56 mt-2 origin-top-right bg-white rounded-md shadow-lg user-menu ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="menu-button" tabindex="-1">
        <div class="py-1" role="none">

          <a href="/logout" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem" tabindex="-1" id="menu-item-0">Logout</a>
          
        </div>
      </div>
    </div>
  </div>
</div>