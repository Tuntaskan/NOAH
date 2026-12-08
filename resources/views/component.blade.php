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

<div class="min-h-screen bg-white">
    <div class="p-12 text-center">
        <h1 class="text-2xl font-bold text-pink-700 ">Our featured blogs</h1>
        <p class="text-sm text-purple-700">have a look at our most popular blogs specially picked up for you</p>
    </div>
    <div class="lg:flex lg:justify-around lg:items-center">
        <div class="m-6">
            <div class="max-w-xl m-auto bg-gray-100 rounded-lg shadow-sm ">

                <div>
                    <div class="py-4 mx-8 text-3xl sm:flex sm:items-center">
                        <svg class="" xmlns="http://www.w3.org/2000/svg" width="64" height="64">
                            <defs>
                                <linearGradient x1="0" y1="-21.333" y2="85.333" id="A" x2="64"
                                    gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#6b46c1" offset="0%" />
                                    <stop stop-color="#b83280" offset="100%" />
                                </linearGradient>
                            </defs>
                            <path
                                d="M16 25.6c2.133-8.533 7.467-12.8 16-12.8 12.8 0 14.4 9.6 20.8 11.2 4.267 1.067 8-.533 11.2-4.8C61.867 27.733 56.533 32 48 32c-12.8 0-14.4-9.6-20.8-11.2-4.267-1.067-8 .533-11.2 4.8zM0 44.8C2.133 36.267 7.467 32 16 32c12.8 0 14.4 9.6 20.8 11.2 4.267 1.067 8-.533 11.2-4.8-2.133 8.533-7.467 12.8-16 12.8-12.8 0-14.4-9.6-20.8-11.2-4.267-1.067-8 .533-11.2 4.8z"
                                fill="url(#A)" fill-rule="evenodd" />
                        </svg>
                        <h1 class="p-4 text-pink-700">Getting Started with Tailwindcss</h1>
                    </div>
                    <div>
                        <p class="px-8 pb-4 text-justify text-purple-700">Lorem ipsum dolor sit amet, consectetur
                            adipiscing
                            elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad
                            minim
                            veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
                            consequat.
                            Duis
                            aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla
                            pariatur.</p>
                    </div>
                </div>
                <div class="relative">
                    <div class="relative h-16 bg-gray-100">
                        <h1
                            class="absolute bottom-0 right-0 m-8 text-purple-700 cursor-pointer text-md hover:text-pink-700 hover:underline">
                            Read full article</h1>
                        <h1 class="absolute bottom-0 right-0 mx-8 my-3 text-sm text-gray-500">posted on 1st Oct.
                            2020 |
                            5
                            min. read</h1>
                    </div>
                    <div
                        class="absolute bottom-0 left-0 w-16 h-16 mb-8 ml-8 border-2 border-gray-200 rounded-full bg-gradient-to-r from-purple-700 to-pink-700">
                        <svg class="pl-1 m-2 text-gray-100 fill-current" xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24" fill="black" width="40px" height="40px">
                            <path d="M0 0h24v24H0z" fill="none" />
                            <path
                                d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                        </svg>
                    </div>
                    <div class="h-16 text-gray-100 rounded-b-lg bg-gradient-to-r from-purple-700 to-pink-700">
                        <h1
                            class="absolute bottom-0 left-0 pb-4 pl-32 text-xl font-semibold cursor-pointer hover:underline sm:hover:no-underline sm:cursor-default">
                            Nitish Kumar Sharma</h1>
                        <div
                            class="absolute bottom-0 right-0 hidden px-2 py-1 mx-8 my-4 text-sm text-gray-100 border-2 border-gray-100 border-solid rounded opacity-100 cursor-pointer sm:flex hover:opacity-75">
                            <h2>view profile</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="m-6">
            <div class="max-w-xl m-auto bg-gray-100 rounded-lg shadow-sm">
                <div>
                    <div class="py-4 mx-8 text-3xl sm:flex sm:items-center">
                        <svg class="" xmlns="http://www.w3.org/2000/svg" width="64" height="64">
                            <defs>
                                <linearGradient x1="0" y1="-21.333" y2="85.333" id="A" x2="64"
                                    gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#6b46c1" offset="0%" />
                                    <stop stop-color="#b83280" offset="100%" />
                                </linearGradient>
                            </defs>
                            <path
                                d="M16 25.6c2.133-8.533 7.467-12.8 16-12.8 12.8 0 14.4 9.6 20.8 11.2 4.267 1.067 8-.533 11.2-4.8C61.867 27.733 56.533 32 48 32c-12.8 0-14.4-9.6-20.8-11.2-4.267-1.067-8 .533-11.2 4.8zM0 44.8C2.133 36.267 7.467 32 16 32c12.8 0 14.4 9.6 20.8 11.2 4.267 1.067 8-.533 11.2-4.8-2.133 8.533-7.467 12.8-16 12.8-12.8 0-14.4-9.6-20.8-11.2-4.267-1.067-8 .533-11.2 4.8z"
                                fill="url(#A)" fill-rule="evenodd" />
                        </svg>
                        <h1 class="p-4 text-pink-700">Getting Started with Tailwindcss</h1>
                    </div>
                    <div>
                        <p class="px-8 pb-4 text-justify text-purple-700">Lorem ipsum dolor sit amet, consectetur
                            adipiscing
                            elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad
                            minim
                            veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
                            consequat.
                            Duis
                            aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla
                            pariatur.</p>
                    </div>
                </div>
                <div class="relative">
                    <div class="relative h-16 bg-gray-100">
                        <h1
                            class="absolute bottom-0 right-0 m-8 text-purple-700 cursor-pointer text-md hover:text-pink-700 hover:underline">
                            Read full article</h1>
                        <h1 class="absolute bottom-0 right-0 mx-8 my-3 text-sm text-gray-500">posted on 1st Oct.
                            2020 |
                            5
                            min. read</h1>
                    </div>
                    <div
                        class="absolute bottom-0 left-0 w-16 h-16 mb-8 ml-8 border-2 border-gray-200 rounded-full bg-gradient-to-r from-purple-700 to-pink-700">
                        <svg class="pl-1 m-2 text-gray-100 fill-current" xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24" fill="black" width="40px" height="40px">
                            <path d="M0 0h24v24H0z" fill="none" />
                            <path
                                d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                        </svg>
                    </div>
                    <div class="h-16 text-gray-100 rounded-b-lg bg-gradient-to-r from-purple-700 to-pink-700">
                        <h1
                            class="absolute bottom-0 left-0 pb-4 pl-32 text-xl font-semibold cursor-pointer hover:underline sm:hover:no-underline sm:cursor-default">
                            Nitish Kumar Sharma</h1>
                        <div
                            class="absolute bottom-0 right-0 hidden px-2 py-1 mx-8 my-4 text-sm text-gray-100 border-2 border-gray-100 border-solid rounded opacity-100 cursor-pointer sm:flex hover:opacity-75">
                            <h2>view profile</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="">
        <p class="m-12 text-center text-gray-500 cursor-pointer txt-sm hover:underline hover:text-gray-700">view all
        </p>
    </div>
</div>
@endsection

