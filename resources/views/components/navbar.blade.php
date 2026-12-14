<div>
   <nav class="fixed top-0 z-50 w-full bg-white border-b border-slate-200">
      <div class="px-3 py-3 lg:px-5 lg:pl-3">
         <div class="flex items-center justify-between">
            <div class="flex items-center justify-start rtl:justify-end">
               <button data-drawer-target="top-bar-sidebar" data-drawer-toggle="top-bar-sidebar"
                  aria-controls="top-bar-sidebar" type="button"
                  class="inline-flex items-center p-2 text-sm text-slate-600 rounded-lg sm:hidden hover:bg-slate-100 hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                  <span class="sr-only">Open sidebar</span>
                  <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20"
                     xmlns="http://www.w3.org/2000/svg">
                     <path clip-rule="evenodd" fill-rule="evenodd"
                        d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z">
                     </path>
                  </svg>
               </button>
               <a href="#" class="flex ms-2 md:me-24">
                  <img src="{{ asset('assets/Logo_DestinasiKita.png') }}" class="h-7" alt="Destinasi Kita Logo" />
               </a>
            </div>
            <div class="flex items-center">
               <div class="flex items-center ms-3 relative">
                  <div>
                     <button type="button"
                        class="flex items-center gap-2 text-sm bg-slate-100 hover:bg-emerald-50 p-1 pe-3 rounded-full border border-slate-200 transition focus:ring-4 focus:ring-emerald-200"
                        aria-expanded="false" data-dropdown-toggle="dropdown-user">
                        <span class="sr-only">Open user menu</span>
                        <img class="w-8 h-8 rounded-full object-cover ring-2 ring-emerald-500/40"
                           src="https://flowbite.com/docs/images/people/profile-picture-5.jpg"
                           alt="user photo">
                        <span class="hidden md:inline text-xs font-semibold text-slate-700">
                           {{ Auth::user()->name ?? 'Admin Destinasi Kita' }}
                        </span>
                     </button>
                  </div>
                  <div class="z-50 hidden my-4 w-56 text-base list-none bg-white border border-slate-200 divide-y divide-slate-100 rounded-xl shadow-lg"
                     id="dropdown-user">
                     <div class="px-4 py-3 bg-emerald-50/50 rounded-t-xl" role="none">
                        <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700" role="none">
                           Akun Pengelola
                        </p>
                        <p class="mt-1 text-sm font-semibold text-slate-900 truncate" role="none">
                           {{ Auth::user()->name ?? 'Admin Destinasi Kita' }}
                        </p>
                        <p class="text-xs font-medium text-slate-500 truncate" role="none">
                           {{ Auth::user()->email ?? 'admin@destinasikita.id' }}
                        </p>
                     </div>
                     <ul class="py-1.5" role="none">
                        <li>
                           <a href="{{ route('dashboard') }}"
                              class="flex items-center gap-2.5 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition"
                              role="menuitem">
                              <span>Dashboard</span>
                           </a>
                        </li>
                        <li>
                           <a href="#"
                              class="flex items-center gap-2.5 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition"
                              role="menuitem">
                              <span>Settings</span>
                           </a>
                        </li>
                     </ul>
                     <div class="py-1.5" role="none">
                        <a href="#"
                           class="flex items-center gap-2.5 px-4 py-2 text-sm font-medium text-rose-600 hover:bg-rose-50 hover:text-rose-700 transition rounded-b-xl"
                           role="menuitem">
                           <span>Sign out</span>
                        </a>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </nav>
</div>