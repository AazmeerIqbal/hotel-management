<!DOCTYPE html>
<html lang="en">

<head>
   @include('home.head')
</head>
<!-- body -->

<body class="main-layout">
   <!-- loader  -->
   <div class="loader_bg">
      <div class="loader"><img src="images/loading.gif" alt="#" /></div>
   </div>
   <!-- end loader -->
   <!-- header -->
   <header>
      <!-- header inner -->
      @include('home.navbar')
   </header>
   <!-- end header inner -->
   <!-- end header -->
   <!-- banner -->
   <section class="banner_main">
      <!-- Hero Section Slider -->
      @include('home.slider')
   </section>
   <!-- end banner -->
   <!-- about -->
   <div class="about">
      @include('home.about')
   </div>
   <!-- end about -->
   <!-- our_room -->
   <div class="our_room">
      @include('home.room')
   </div>
   <!-- end our_room -->
   <!-- gallery -->
   <div class="gallery">
      @include('home.gallery')
   </div>
   <!-- end gallery -->
   <!-- blog -->
   <div class="blog">
      @include('home.blog')
   </div>
   <!-- end blog -->
   <!--  contact -->
   <div class="contact">
      @include('home.contact')
   </div>
   <!-- end contact -->
   <!--  footer -->
   @include('home.footer')
</body>

</html>