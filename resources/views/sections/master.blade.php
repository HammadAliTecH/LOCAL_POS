<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Document</title>
<!-- BOOTSTRAP LIBRARY CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" >
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<!-- ICON LIBRARIES CDN  -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/remixicon@4.9.1/fonts/remixicon.css" rel="stylesheet">
<!-- SWEET ALERT CDN  -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.23.0/sweetalert2.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.23.0/sweetalert2.min.css">
{{-- LINKS --}}
<meta name='store_cat_link' content="{{ route('category.store') }}" >
{{-- CSRF TOKEN --}}
<meta name='csrf-token' content="{{ csrf_token() }}" >
{{-- ------------------------------------------------------- --}}
<link rel="stylesheet" href="{{ asset('asset/css/index.css') }}">
</head>
<body>
    <div class="container-fluid">
    <div class="row mt-3">
@include('partials.sidebar')
<div class="col-lg-10">
@include('partials.header')
@include('sections.category')
@include('sections.product')
          </div>
        </div>
    </div>
@include('models.category_models')
@include('models.product_models')
{{-- <script src="{{ asset('asset/js/product.js') }}" ></script> --}}
<script src="{{ asset('asset/js/category.js') }}" ></script>
{{-- <script src="{{ asset('asset/js/panel.js') }}" ></script> --}}
</body>
</html>