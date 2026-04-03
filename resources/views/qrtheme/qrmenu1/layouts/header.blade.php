<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Document</title>

    <!-- bootstrap css link  -->
    {{-- <link rel="stylesheet" href="css/bootstrap.min.css"> --}}
    <link rel="stylesheet" href="{{ asset('qrmenu1/css/bootstrap.min.css') }}">
    <!-- <link rel="stylesheet" href="css/all.min.css"> -->
    {{-- <link rel="stylesheet" href="css/font.css"> --}}
     {{-- <link rel="stylesheet" href="{{ asset('qrmenu/fonts/fonts.css') }}"> --}}
     <link rel="stylesheet" href="{{ asset('qrmenu1/css/font.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" />
    {{-- <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/style.css"> --}}
    <link rel="stylesheet" href="{{ asset('qrmenu1/css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('qrmenu1/css/style.css') }}">


  <style>

    .swiper {
      width: 100%;
    }
.swiper-wrapper{
    height: auto !important;
}
    .swiper-slide {
      display: flex;
      justify-content: center;
      align-items: center;
      height:auto !important; 
    }

    .swiper-slide img {
      width: 100%;
      height: auto; /* 🔥 auto height */
      display: block;
    }

    /* *************success msg cart add upate******* */
    .cart-toast {
      position: fixed;
      top: 20px; /* 🔥 bottom ki jagah top */
      left: 50%;
      transform: translateX(-50%) translateY(-100px); /* upar hidden */
      background: #222;
      color: #fff;
      padding: 12px 18px;
      border-radius: 30px;
      font-size: 14px;
      display: flex;
      align-items: center;
      gap: 10px;
      z-index: 99999999999;
      opacity: 0;
      transition: all 0.4s ease;
  }

  /* show animation */
  .cart-toast.show {
      transform: translateX(-50%) translateY(0); /* slide down */
      opacity: 1;
  }
  /* *************success msg cart add end******* */
  </style>

</head>

<body>