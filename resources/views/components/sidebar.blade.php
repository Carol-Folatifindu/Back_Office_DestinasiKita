<div>
   <aside id="top-bar-sidebar" class="fixed top-0 left-0 z-40 w-64 h-screen pt-20 transition-transform -translate-x-full bg-slate-900 border-r border-slate-800 sm:translate-x-0 flex flex-col justify-between" aria-label="Sidebar">
      <div class="px-3 pb-4 overflow-y-auto bg-slate-900">
         <ul class="space-y-2">
            <li>
               <a href="{{ route('dashboard') }}" class="flex items-center p-2.5 rounded-lg group transition duration-150 {{ request()->routeIs('dashboard') ? 'bg-emerald-600 text-emerald-50 font-semibold shadow-sm' : 'text-slate-300 font-medium hover:bg-slate-800 hover:text-emerald-300' }}">
                  <svg class="w-5 h-5 transition duration-75 {{ request()->routeIs('dashboard') ? 'text-emerald-200' : 'text-slate-400 group-hover:text-emerald-400' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 21">
                     <path fill-rule="evenodd" d="M11.293 3.293a1 1 0 0 1 1.414 0l6 6 2 2a1 1 0 0 1-1.414 1.414L19 12.414V19a2 2 0 0 1-2 2h-3a1 1 0 0 1-1-1v-3h-2v3a1 1 0 0 1-1 1H7a2 2 0 0 1-2-2v-6.586l-.293.293a1 1 0 0 1-1.414-1.414l2-2 6-6Z" clip-rule="evenodd"/>
                  </svg>
                  <span class="transition-all duration-150 {{ request()->routeIs('dashboard') ? 'ms-3.5 tracking-wide text-emerald-50' : 'ms-3 group-hover:ms-3.5' }}">Dashboard</span>
               </a>
            </li>
            <li>
               <a href="{{ route('customers.index') }}" class="flex items-center p-2.5 rounded-lg group transition duration-150 {{ request()->routeIs('customers.*') ? 'bg-emerald-600 text-emerald-50 font-semibold shadow-sm' : 'text-slate-300 font-medium hover:bg-slate-800 hover:text-emerald-300' }}">
                  <svg class="shrink-0 w-5 h-5 transition duration-75 {{ request()->routeIs('customers.*') ? 'text-emerald-200' : 'text-slate-400 group-hover:text-emerald-400' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 18">
                     <path d="M14 2a3.963 3.963 0 0 0-1.4.267 6.439 6.439 0 0 1-1.331 6.638A4 4 0 1 0 14 2Zm1 9h-1.264A6.957 6.957 0 0 1 15 15v2a2.97 2.97 0 0 1-.184 1H19a1 1 0 0 0 1-1v-1a5.006 5.006 0 0 0-5-5ZM6.5 9a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9ZM8 10H5a5.006 5.006 0 0 0-5 5v2a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-2a5.006 5.006 0 0 0-5-5Z"/>
                  </svg>
                  <span class="flex-1 whitespace-nowrap transition-all duration-150 {{ request()->routeIs('customers.*') ? 'ms-3.5 tracking-wide text-emerald-50' : 'ms-3 group-hover:ms-3.5' }}">Customer</span>
               </a>
            </li>
            <li>
               <a href="#" class="flex items-center p-2.5 rounded-lg group transition duration-150 {{ request()->routeIs('destinasi.*') ? 'bg-emerald-600 text-emerald-50 font-semibold shadow-sm' : 'text-slate-300 font-medium hover:bg-slate-800 hover:text-emerald-300' }}">
                  <svg class="shrink-0 w-5 h-5 transition duration-75 {{ request()->routeIs('destinasi.*') ? 'text-emerald-200' : 'text-slate-400 group-hover:text-emerald-400' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 20">
                     <path d="M8 0a7.992 7.992 0 0 0-6.583 12.535 1 1 0 0 0 .12.183l.12.146c.112.145.227.285.326.4l5.245 6.374a1 1 0 0 0 1.556-.002l5.245-6.374c.1-.115.214-.255.326-.4l.12-.146a1 1 0 0 0 .12-.183A7.992 7.992 0 0 0 8 0Zm0 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6Z"/>
                  </svg>
                  <span class="flex-1 whitespace-nowrap transition-all duration-150 {{ request()->routeIs('destinasi.*') ? 'ms-3.5 tracking-wide text-emerald-50' : 'ms-3 group-hover:ms-3.5' }}">Destinasi</span>
               </a>
            </li>
            <li>
               <a href="#" class="flex items-center p-2.5 rounded-lg group transition duration-150 {{ request()->routeIs('akomodasi.*') ? 'bg-emerald-600 text-emerald-50 font-semibold shadow-sm' : 'text-slate-300 font-medium hover:bg-slate-800 hover:text-emerald-300' }}">
                  <svg class="shrink-0 w-5 h-5 transition duration-75 {{ request()->routeIs('akomodasi.*') ? 'text-emerald-200' : 'text-slate-400 group-hover:text-emerald-400' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 18">
                     <path d="M18 0H2a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2ZM5 15H3v-2h2v2Zm0-4H3V9h2v2Zm0-4H3V5h2v2Zm4 8H7v-2h2v2Zm0-4H7V9h2v2Zm0-4H7V5h2v2Zm4 8h-2v-2h2v2Zm0-4h-2V9h2v2Zm0-4h-2V5h2v2Zm4 8h-2v-6h2v6Zm0-8h-2V5h2v2Z"/>
                  </svg>
                  <span class="flex-1 whitespace-nowrap transition-all duration-150 {{ request()->routeIs('akomodasi.*') ? 'ms-3.5 tracking-wide text-emerald-50' : 'ms-3 group-hover:ms-3.5' }}">Akomodasi</span>
               </a>
            </li>
            <li>
               <a href="#" class="flex items-center p-2.5 rounded-lg group transition duration-150 {{ request()->routeIs('transportasi.*') ? 'bg-emerald-600 text-emerald-50 font-semibold shadow-sm' : 'text-slate-300 font-medium hover:bg-slate-800 hover:text-emerald-300' }}">
                  <svg class="shrink-0 w-5 h-5 transition duration-75 {{ request()->routeIs('transportasi.*') ? 'text-emerald-200' : 'text-slate-400 group-hover:text-emerald-400' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 18">
                     <path d="M18 1H2a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h1v2a1 1 0 0 0 2 0v-2h10v2a1 1 0 0 0 2 0v-2h1a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2ZM5 11a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3Zm10 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3Zm3-4H2V3h16v4Z"/>
                  </svg>
                  <span class="flex-1 whitespace-nowrap transition-all duration-150 {{ request()->routeIs('transportasi.*') ? 'ms-3.5 tracking-wide text-emerald-50' : 'ms-3 group-hover:ms-3.5' }}">Transportasi</span>
               </a>
            </li>
            <li>
               <a href="#" class="flex items-center p-2.5 rounded-lg group transition duration-150 {{ request()->routeIs('konsumsi.*') ? 'bg-emerald-600 text-emerald-50 font-semibold shadow-sm' : 'text-slate-300 font-medium hover:bg-slate-800 hover:text-emerald-300' }}">
                  <svg class="shrink-0 w-5 h-5 transition duration-75 {{ request()->routeIs('konsumsi.*') ? 'text-emerald-200' : 'text-slate-400 group-hover:text-emerald-400' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                     <path d="M7.5 1a.75.75 0 0 1 .75.75V7.5a2.25 2.25 0 0 1-1.5 2.122V18.25a.75.75 0 0 1-1.5 0V9.622A2.25 2.25 0 0 1 3.75 7.5V1.75a.75.75 0 0 1 1.5 0V6.5h.75V1.75a.75.75 0 0 1 1.5 0V6.5h.75V1.75A.75.75 0 0 1 7.5 1Zm7.75 0a.75.75 0 0 1 .75.75v16.5a.75.75 0 0 1-1.5 0v-6.75h-1.25a.75.75 0 0 1-.75-.75V6.5a5.5 5.5 0 0 1 3-4.917V1.75a.75.75 0 0 1 .75-.75Z"/>
                  </svg>
                  <span class="flex-1 whitespace-nowrap transition-all duration-150 {{ request()->routeIs('konsumsi.*') ? 'ms-3.5 tracking-wide text-emerald-50' : 'ms-3 group-hover:ms-3.5' }}">Konsumsi</span>
               </a>
            </li>
         </ul>
      </div>

      <!-- Bagian bawah sidebar lebih berisi -->
      <div class="p-3 space-y-2.5 border-t border-slate-800 bg-slate-900">
         <div class="p-3 rounded-xl bg-slate-800/80 border border-slate-700/70">
            <div class="flex items-center justify-between">
               <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-emerald-400">
                  <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                  Panel Operasional
               </span>
               <span class="px-1.5 py-0.5 text-[10px] font-medium rounded bg-emerald-950 text-emerald-300 border border-emerald-800/70">
                  v1.0
               </span>
            </div>
            <p class="mt-1.5 text-xs font-medium text-slate-200">
               DestinasiKita Backoffice
            </p>
            <p class="mt-0.5 text-[11px] text-slate-400">
               {{ now()->translatedFormat('d M Y') }} • Travel More, Together
            </p>
         </div>

         <div class="flex items-center justify-between px-1 text-[11px] text-slate-500">
            <span>© {{ date('Y') }} DestinasiKita</span>
            <span class="text-slate-400">Admin Mode</span>
         </div>
      </div>
   </aside>
</div>