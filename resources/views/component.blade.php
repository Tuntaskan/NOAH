@extends('layouts.app')

@section('content')
<div class="rounded-2xl bg-navy p-5 shadow-lg ring-1 ring-white/10">
  <div class="flex items-start justify-between">
    <p class="text-sm font-medium text-slate-300">Characters</p>
    <span class="rounded-xl bg-glow/15 p-2 text-glow">
      <!-- ikon SVG di sini -->
    </span>
  </div>
  <p class="mt-3 text-3xl font-extrabold text-white">

  </p>
  <p class="mt-1 text-xs text-slate-400">+3 bulan ini</p>
</div>    
<tr class="border-b border-white/5 transition hover:bg-white/5">
  <td class="px-4 py-3 font-semibold text-white">
    
  </td>
  <td class="px-4 py-3 text-slate-300"></td>
  <td class="px-4 py-3">
    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-400/10 px-2.5 py-1 text-xs font-bold text-emerald-300 ring-1 ring-emerald-400/30">
      <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
      Active
    </span>
  </td>
</tr>    

<div class="flex flex-col items-center justify-center h-screen bg-gray-100 sm:flex-row">
    <div class="p-4 sm:w-1/2 lg:w-1/3">
        <div class="flex flex-col overflow-hidden transition duration-500 ease-in-out transform bg-white rounded-lg shadow-2xl hover:scale-105">
            <img class="h-56 rounded-t-lg" alt="article image"
                src="https://images.unsplash.com/photo-1472437774355-71ab6752b434?ixlib=rb-1.2.1&amp;ixid=eyJhcHBfaWQiOjEyMDd9&amp;auto=format&amp;fit=crop&amp;w=967&amp;q=80">
            <div class="px-6 pt-4 mb-2 text-xl font-bold">
                <span>Introduction to HTML</span>
            </div>
            <div class="px-6 pt-2">
                <small>John Doe | 2020-10-06</small>
                <div class="overflow-hidden h-16 ...">HTML Introduction for beginner.</div>
            </div>
            <div class="px-6 pb-4">
                <a href="#"
                    class="inline-block px-3 py-1 my-1 mr-2 text-sm font-semibold text-white bg-teal-400 rounded-full">#HTML</a>
                <a href="#"
                    class="inline-block px-3 py-1 my-1 mr-2 text-sm font-semibold text-white bg-teal-400 rounded-full">#CSS</a>
                <a href="#"
                    class="inline-block px-3 py-1 my-1 mr-2 text-sm font-semibold text-white bg-teal-400 rounded-full">#Web</a>
            </div>
        </div>
    </div>
    <div class="p-4 sm:w-1/2 lg:w-1/3">
        <div class="flex flex-col overflow-hidden transition duration-500 ease-in-out transform bg-white rounded-lg shadow-2xl hover:scale-105">
            <img class="h-56 rounded-t-lg" alt="article image"
                src="https://images.unsplash.com/photo-1593720219276-0b1eacd0aef4?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=1343&q=80">
            <div class="px-6 pt-4 mb-2 text-xl font-bold">
                <span>Introduction to HTML</span>
            </div>
            <div class="px-6 pt-2">
                <small>John Doe | 2020-10-06</small>
                <div class="overflow-hidden h-16 ...">HTML Introduction for beginner.</div>
            </div>
            <div class="px-6 pb-4">
                <a href="#"
                    class="inline-block px-3 py-1 my-1 mr-2 text-sm font-semibold text-white bg-teal-400 rounded-full">#HTML</a>
                <a href="#"
                    class="inline-block px-3 py-1 my-1 mr-2 text-sm font-semibold text-white bg-teal-400 rounded-full">#CSS</a>
                <a href="#"
                    class="inline-block px-3 py-1 my-1 mr-2 text-sm font-semibold text-white bg-teal-400 rounded-full">#Web</a>
            </div>
        </div>
    </div>
</div>
@endsection

