@extends('user-layouts.user-sidebar')

@section('container')
<link rel="stylesheet" href="{{ asset('css/user-layouts/cart.css') }}">


<!-- CSRF Token -->
<meta name="csrf-token" content="{{ csrf_token() }}">
<div class="cart-container">
    <h1 class="text-3xl font-bold text-brown-800 mb-6">Keranjang Belanja</h1>
    
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div id="cart-items" class="divide-y divide-gray-200">
            <!-- Items akan diisi oleh JavaScript -->
            <div class="text-center py-8" id="empty-cart-message">
                <i class="fas fa-shopping-cart text-5xl text-gray-300 mb-4"></i>
                <p class="text-gray-500 text-lg">Keranjang belanja Anda kosong</p>
                <a href="{{ route('user.menu') }}" class="inline-block mt-4 px-6 py-2 bg-amber-400 hover:bg-amber-500 text-brown-900 rounded-lg font-medium transition duration-150 ease-in-out">
                    <i class="fas fa-utensils mr-2"></i> Lihat Menu
                </a>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-md p-6" id="cart-summary" style="display: none;">
        <h2 class="text-xl font-semibold text-brown-800 mb-4">Ringkasan Pesanan</h2>
        <div class="flex justify-between mb-2">
            <span>Subtotal</span>
            <span id="subtotal">Rp 0</span>
        </div>
        <div class="flex justify-between mb-4 pb-4 border-b border-gray-200">
            <span>Pajak (3%)</span>
            <span id="tax">Rp 0</span>
        </div>
        <div class="flex justify-between mb-6">
            <span class="text-lg font-bold">Total</span>
            <span class="text-lg font-bold" id="total">Rp 0</span>
        </div>
        <div class="text-right">
            <button id="checkout-btn" class="px-6 py-2 bg-amber-400 hover:bg-amber-500 text-brown-900 rounded-lg font-medium transition duration-150 ease-in-out">
                <i class="fas fa-cash-register mr-2"></i> Checkout
            </button>
        </div>
    </div>
</div>

<!-- Template untuk item keranjang -->
<template id="cart-item-template">
    <div class="cart-item py-4 flex flex-col sm:flex-row items-start sm:items-center" data-id="">
        <div class="flex-shrink-0 w-24 h-24 bg-gray-100 rounded-md overflow-hidden mr-4 mb-4 sm:mb-0">
            <img class="w-full h-full object-cover item-image" src="" alt="Menu item">
        </div>
        <div class="flex-grow">
            <h3 class="text-lg font-semibold text-brown-800 item-name"></h3>
            <p class="text-gray-500 text-sm item-notes"></p>
            <div class="flex items-center mt-2">
                <div class="flex items-center border border-gray-300 rounded-lg">
                    <button class="decrement-btn px-3 py-1 text-gray-600 hover:bg-gray-100 rounded-l-lg focus:outline-none">
                        <i class="fas fa-minus"></i>
                    </button>
                    <span class="item-quantity px-3 py-1">1</span>
                    <button class="increment-btn px-3 py-1 text-gray-600 hover:bg-gray-100 rounded-r-lg focus:outline-none">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
                <button class="remove-btn ml-4 text-red-500 hover:text-red-700 focus:outline-none">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
        <div class="font-semibold text-brown-800 item-price mt-4 sm:mt-0"></div>
    </div>
</template>


<script src="{{ asset('js/user-layouts/cart.js') }}"></script>
@endsection