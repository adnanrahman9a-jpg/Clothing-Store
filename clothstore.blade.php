<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adnan Rahman FashionCo. | Minimalist Clothing Store</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-50 text-gray-900 font-sans" x-data="{ cartOpen: false, modalOpen: false, activeProduct: {}, cart: [] }">

    <nav class="bg-white border-b border-gray-100 sticky top-0 z-40 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center space-x-8">
                    <a href="#" class="text-xl font-bold tracking-wider text-black">AdnanFahionin.</a>
                    <div class="hidden md:flex space-x-6 text-sm font-medium text-gray-600">
                        <a href="#" class="hover:text-black transition">New Arrivals</a>
                        <a href="#" class="hover:text-black transition">Clothing</a>
                        <a href="#" class="hover:text-black transition">Accessories</a>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <button @click="cartOpen = true" class="relative p-2 text-gray-700 hover:text-black transition">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1,0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0,1-1.12-1.243l1.264-12A1.125 1.125 0 0,1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1,1-.75 0 .375.375 0 0,1 .75 0Zm7.5 0a.375.375 0 1,1-.75 0 .375.375 0 0,1 .75 0Z" />
                        </svg>
                        <span class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white bg-black rounded-full" x-text="cart.length">0</span>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <header class="relative bg-gray-900 text-white overflow-hidden h-[70vh] flex items-center">
        <div class="absolute inset-0 opacity-60 bg-cover bg-center" style="background-image: url('https://scontent.fdac138-2.fna.fbcdn.net/v/t39.30808-6/483098934_628616833208590_7208426960572788813_n.jpg?stp=dst-jpg_tt6&cstp=mx1440x1440&ctp=s1440x1440&_nc_cat=101&ccb=1-7&_nc_sid=127cfc&_nc_ohc=Sxmz0EF64YoQ7kNvwG9OuaM&_nc_oc=AdrHPdP4DGRu3YfaW-5F9o6SuIeSUfT6ISUCroA77X6xaECeYHbhhYORgpD4AAhIJhQ&_nc_zt=23&_nc_ht=scontent.fdac138-2.fna&_nc_gid=g1ReTKPTGu8KCmwml7mR-Q&_nc_ss=7c2a8&oh=00_Af-u3CQPJKSkclWeAdJh1iIS2z9k17uDQmoCF2DW6ZUVeA&oe=6A3008B9');"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full z-10">
            <span class="text-xs uppercase tracking-widest font-semibold text-gray-300">New Collection 2026</span>
            <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight mt-2 mb-6">Essentials for <br>Everyday Living.</h1>
            <a href="#shop" class="inline-block bg-white text-black px-8 py-3 font-medium text-sm hover:bg-gray-100 transition rounded-sm">Shop The Drops</a>
        </div>
    </header>

    <main id="shop" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex items-baseline justify-between border-b border-gray-200 pb-6 mb-8">
            <h2 class="text-2xl font-bold tracking-tight">Curated Clothing</h2>
            <p class="text-sm text-gray-500">Showing modern, premium cuts</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-y-10 gap-x-6">
            
            <div class="group relative flex flex-col justify-between">
                <div class="w-full min-h-80 bg-gray-200 aspect-w-1 aspect-h-1 rounded-md overflow-hidden group-hover:opacity-75 lg:h-80 relative">
                    <img src="https://scontent.fdac138-2.fna.fbcdn.net/v/t39.30808-6/539035104_755953080474964_5514562778503742978_n.jpg?stp=dst-jpg_tt6&cstp=mx1440x1440&ctp=s1440x1440&_nc_cat=103&ccb=1-7&_nc_sid=127cfc&_nc_ohc=fO1x9tDO3SoQ7kNvwEC_UB1&_nc_oc=AdpSjl96Mu4c1Gnzqk63tvGpJo6cjwUXHNJTYu8GsKiicew2FwZ61ZHvj9x644fOZ3w&_nc_zt=23&_nc_ht=scontent.fdac138-2.fna&_nc_gid=D77YiwZ7_EWhUCO3nzv4Zg&_nc_ss=7c2a8&oh=00_Af-eAvBOpKaH1RR1bldvc2PCs7GTvPlGX8YCEUS5TP92nA&oe=6A302DEA" class="w-full h-full object-center object-cover lg:w-full lg:h-full">
                    <button @click="modalOpen = true; activeProduct = {name: 'Premium Boxy Tee', price: 45.00, img: 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=600&q=80', desc: 'A heavy-weight, relaxed fit organic cotton tee tailored for contemporary layering.'}" class="absolute bottom-4 left-4 right-4 bg-white text-black py-2 text-xs font-semibold tracking-wider opacity-0 group-hover:opacity-100 transition shadow-md uppercase">Quick View</button>
                </div>
                <div class="mt-4 flex justify-between">
                    <div>
                        <h3 class="text-sm font-medium text-gray-700">Boston T-Shirt</h3>
                        <p class="mt-1 text-sm text-gray-500">Made In Usa</p>
                    </div>
                    <p class="text-sm font-semibold text-gray-900">$45.00</p>
                </div>
            </div>

            <div class="group relative flex flex-col justify-between">
                <div class="w-full min-h-80 bg-gray-200 aspect-w-1 aspect-h-1 rounded-md overflow-hidden group-hover:opacity-75 lg:h-80 relative">
                    <img src="https://scontent.fdac138-1.fna.fbcdn.net/v/t39.30808-6/482325146_623944543675819_5034134210793438840_n.jpg?stp=dst-jpg_tt6&cstp=mx1440x1440&ctp=s1440x1440&_nc_cat=100&ccb=1-7&_nc_sid=127cfc&_nc_ohc=a3eOpqSDtmIQ7kNvwEpgQHV&_nc_oc=AdrN2EDeNGHA7WFU-o0MEYsxF6yDzzLVlaqFVjhlTUhLdhcHoGLFXG8wFZRRDzBOkaE&_nc_zt=23&_nc_ht=scontent.fdac138-1.fna&_nc_gid=-TJMFkewyoWHTH0P_jfgug&_nc_ss=7c2a8&oh=00_Af96KKwEyC6-pwb32FyLfn4VyNbBo26U0O6oUQy5xfWoFw&oe=6A301F9D" alt="Leather Jacket" class="w-full h-full object-center object-cover lg:w-full lg:h-full">
                    <button @click="modalOpen = true; activeProduct = {name: 'Heritage Leather Jacket', price: 280.00, img: 'https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=600&q=80', desc: 'Crafted from supple full-grain leather, featuring robust hardware that patinas beautifully with time.'}" class="absolute bottom-4 left-4 right-4 bg-white text-black py-2 text-xs font-semibold tracking-wider opacity-0 group-hover:opacity-100 transition shadow-md uppercase">Quick View</button>
                </div>
                <div class="mt-4 flex justify-between">
                    <div>
                        <h3 class="text-sm font-medium text-gray-700">Gym Essentials</h3>
                        <p class="mt-1 text-sm text-gray-500">Green</p>
                    </div>
                    <p class="text-sm font-semibold text-gray-900">$280.00</p>
                </div>
            </div>

            <div class="group relative flex flex-col justify-between">
                <div class="w-full min-h-80 bg-gray-200 aspect-w-1 aspect-h-1 rounded-md overflow-hidden group-hover:opacity-75 lg:h-80 relative">
                    <img src="https://scontent.fdac138-1.fna.fbcdn.net/v/t39.30808-6/639897298_897675522969385_8366284727307414702_n.jpg?stp=dst-jpg_tt6&cstp=mx1080x1440&ctp=s1080x1440&_nc_cat=108&ccb=1-7&_nc_sid=127cfc&_nc_ohc=yn9e0pCgGPIQ7kNvwF-QVog&_nc_oc=AdpyGDerwCzIS4xpmO1293vmmDwpbolqRKhelscA9wgI_CLl0UpCu4zL1hlY-2BmCsk&_nc_zt=23&_nc_ht=scontent.fdac138-1.fna&_nc_gid=F6bYJwfH2GQbA2w73bRL8A&_nc_ss=7c2a8&oh=00_Af_fNYRf_aqPjvmMNpVKxzHAjFgSRQr5kC4_1nIFTaeG6Q&oe=6A30144C" alt="Slim Denim" class="w-full h-full object-center object-cover lg:w-full lg:h-full">
                    <button @click="modalOpen = true; activeProduct = {name: 'Selvedge Denim Jeans', price: 110.00, img: 'https://images.unsplash.com/photo-1542272604-787c3835535d?auto=format&fit=crop&w=600&q=80', desc: 'Raw, Japanese selvedge denim cut in a slim, modern silhouette that shapes to your movement.'}" class="absolute bottom-4 left-4 right-4 bg-white text-black py-2 text-xs font-semibold tracking-wider opacity-0 group-hover:opacity-100 transition shadow-md uppercase">Quick View</button>
                </div>
                <div class="mt-4 flex justify-between">
                    <div>
                        <h3 class="text-sm font-medium text-gray-700">Levis T-Shirt</h3>
                        <p class="mt-1 text-sm text-gray-500">Indigo Wash</p>
                    </div>
                    <p class="text-sm font-semibold text-gray-900">$110.00</p>
                </div>
            </div>

            <div class="group relative flex flex-col justify-between">
                <div class="w-full min-h-80 bg-gray-200 aspect-w-1 aspect-h-1 rounded-md overflow-hidden group-hover:opacity-75 lg:h-80 relative">
                    <img src="https://scontent.fdac138-2.fna.fbcdn.net/v/t39.30808-6/623676356_881154604621477_8294763701806807999_n.jpg?stp=dst-jpg_tt6&cstp=mx1080x1440&ctp=s1080x1440&_nc_cat=103&ccb=1-7&_nc_sid=127cfc&_nc_ohc=wATtcm5k7JEQ7kNvwFS_Tm9&_nc_oc=AdpDctbEuyb-xV8rQCY3_6a9dVRbJu-AbAakJdl9y-ftgyeeWCrXPMncvqRzxSsN7eQ&_nc_zt=23&_nc_ht=scontent.fdac138-2.fna&_nc_gid=ODTdLH-DLTA_3o03UuFuog&_nc_ss=7c2a8&oh=00_Af9yjGAmkMmVSvKpx2WrUXPHYDhmyk7G2nPzuVFtb1LiUQ&oe=6A301DD0" alt="Knit Sweater" class="w-full h-full object-center object-cover lg:w-full lg:h-full">
                    <button @click="modalOpen = true; activeProduct = {name: 'Oversized Knit Sweater', price: 85.00, img: 'https://images.unsplash.com/photo-1556905055-8f358a7a47b2?auto=format&fit=crop&w=600&q=80', desc: 'Soft-spun merino wool knit designed with dropped shoulders for an effortless aesthetic.'}" class="absolute bottom-4 left-4 right-4 bg-white text-black py-2 text-xs font-semibold tracking-wider opacity-0 group-hover:opacity-100 transition shadow-md uppercase">Quick View</button>
                </div>
                <div class="mt-4 flex justify-between">
                    <div>
                        <h3 class="text-sm font-medium text-gray-700">Denim Black T-shirt</h3>
                        <p class="mt-1 text-sm text-gray-500">Adnan Rahman</p>
                    </div>
                    <p class="text-sm font-semibold text-gray-900">$85.00</p>
                </div>
            </div>
            </div>
    </main>

    <div x-show="modalOpen" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity bg-gray-900 bg-opacity-60" @click="modalOpen = false"></div>

            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="w-full sm:w-1/2">
                            <img :src="activeProduct.img" :alt="activeProduct.name" class="w-full h-72 object-cover rounded-md">
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-6 sm:text-left w-full sm:w-1/2 flex flex-col justify-between">
                            <div>
                                <h3 class="text-xl font-bold text-gray-900" x-text="activeProduct.name"></h3>
                                <p class="text-lg font-semibold text-gray-800 mt-1" x-text="'$' + activeProduct.price"></p>
                                <p class="text-sm text-gray-500 mt-4" x-text="activeProduct.desc"></p>
                            </div>
                            <div class="mt-6">
                                <button @click="cart.push(activeProduct); modalOpen = false; cartOpen = true" class="w-full bg-black text-white py-3 text-sm font-semibold tracking-wide hover:bg-gray-800 transition uppercase">
                                    Add To Bag
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div x-show="cartOpen" class="fixed inset-0 z-50 overflow-hidden" style="display: none;">
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="cartOpen = false"></div>

            <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10">
                <div class="pointer-events-auto w-screen max-w-md">
                    <div class="flex h-full flex-col overflow-y-scroll bg-white shadow-xl">
                        <div class="flex-1 overflow-y-auto px-4 py-6 sm:px-6">
                            <div class="flex items-start justify-between">
                                <h2 class="text-lg font-medium text-gray-900">Shopping Bag</h2>
                                <button @click="cartOpen = false" class="text-gray-400 hover:text-gray-500">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                            </div>

                            <div class="mt-8">
                                <template x-if="cart.length === 0">
                                    <p class="text-gray-500 text-center py-12">Your bag is currently empty.</p>
                                </template>
                                <div class="flow-root">
                                    <ul role="list" class="-my-6 divide-y divide-gray-200">
                                        <template x-for="(item, index) in cart" :key="index">
                                            <li class="flex py-6">
                                                <div class="h-24 w-24 flex-shrink-0 overflow-hidden rounded-md border border-gray-200">
                                                    <img :src="item.img" class="h-full w-full object-cover object-center">
                                                </div>
                                                <div class="ml-4 flex flex-1 flex-col">
                                                    <div>
                                                        <div class="flex justify-between text-base font-medium text-gray-900">
                                                            <h3 x-text="item.name"></h3>
                                                            <p class="ml-4" x-text="'$' + item.price"></p>
                                                        </div>
                                                    </div>
                                                    <div class="flex flex-1 items-end justify-between text-sm">
                                                        <p class="text-gray-500">Qty 1</p>
                                                        <button @click="cart.splice(index, 1)" type="button" class="font-medium text-red-600 hover:text-red-500">Remove</button>
                                                    </div>
                                                </div>
                                            </li>
                                        </template>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-gray-200 px-4 py-6 sm:px-6 bg-gray-50">
                            <div class="flex justify-between text-base font-medium text-gray-900">
                                <p>Subtotal</p>
                                <p x-text="'$' + cart.reduce((sum, item) => sum + item.price, 0)"></p>
                            </div>
                            <p class="mt-0.5 text-sm text-gray-500">Shipping and taxes calculated at checkout.</p>
                            <div class="mt-6">
                                <a href="#" class="flex items-center justify-center rounded-sm border border-transparent bg-black px-6 py-3 text-base font-medium text-white shadow-sm hover:bg-gray-850 w-full text-center uppercase tracking-wide">Checkout</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-white border-t border-gray-200 mt-24">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8 text-center text-sm text-gray-500">
            &copy; 2026 Bagisto ThreadCo Template. Built with Tailwind CSS and Alpine.js.
        </div>
    </footer>

</body>
</html>