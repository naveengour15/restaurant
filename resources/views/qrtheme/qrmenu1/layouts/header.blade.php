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
  </style>

</head>

<body>