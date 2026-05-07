<?php
declare(strict_types=1);

/*
    ============================================================================
      webp.php — Smart PHP WebP Image Resizer
      ============================================================================

      Author: Dirk Zaal / Digizaal
      Location: Amsterdam, The Netherlands
      Website: https://digizaal.nl

    ---------------------------------------------------------------------------
          WHAT THIS SCRIPT DOES
          ---------------------------------------------------------------------------

          webp.php is a single-file PHP/GD image resizer and WebP converter.

          It accepts a local source image through the URL query string, resizes and/or
          crops it, converts the result to WebP, stores the generated WebP file in a
          local server-side cache directory, and serves it with proper browser cache
          headers.

          Supported input formats:

        - JPG / JPEG
                  - PNG
                  - GIF
                  - WebP

              Output format:

        - Always WebP

              This means you can keep your existing image uploads as JPG, PNG, GIF or WebP,
              while serving modern optimized WebP images to the browser.

              ---------------------------------------------------------------------------
              SEO-FRIENDLY IMAGE URLS
              ---------------------------------------------------------------------------

              The script supports SEO-friendly visible filenames by using PATH_INFO.

              Example:

                  /webp.php/my-nice-product-photo.webp?width=800&image=/uploads/product.jpg

              The browser sees:

                  my-nice-product-photo.webp

              But the source image is still:

        /uploads/product.jpg

              The visible filename is not used to find the source image. The actual source
              image is always passed with the `image` parameter.

              ---------------------------------------------------------------------------
              BASIC USAGE
              ---------------------------------------------------------------------------

              Resize to width 800:

        <img src="/webp.php/photo.webp?width=800&image=/uploads/photo.jpg" alt="Photo">

              Resize within width and height:

                  <img src="/webp.php/photo.webp?width=800&height=600&image=/uploads/photo.jpg" alt="Photo">

              Square crop:

                  <img src="/webp.php/avatar.webp?width=400&height=400&cropratio=1:1&image=/uploads/avatar.jpg" alt="Avatar">

              16:9 crop:

        <img src="/webp.php/banner.webp?width=1200&height=675&cropratio=16:9&image=/uploads/banner.jpg" alt="Banner">

              Custom WebP quality:

        <img src="/webp.php/photo.webp?width=800&quality=80&image=/uploads/photo.jpg" alt="Photo">

              Matte transparent PNG/GIF/WebP onto white:

        <img src="/webp.php/logo.webp?width=400&color=ffffff&image=/uploads/logo.png" alt="Logo">

              Bypass cache while testing:

        <img src="/webp.php/photo.webp?width=800&nocache=1&image=/uploads/photo.jpg" alt="Photo">

              ---------------------------------------------------------------------------
              PARAMETERS
              ---------------------------------------------------------------------------

              image       Required. Local source image path starting with /.
                          Example: /uploads/photo.jpg

              width       Optional. Maximum output width in pixels.
                          Example: width=800

    height      Optional. Maximum output height in pixels.
                          Example: height=600

    cropratio   Optional. Ratio to crop before resizing.
                          Examples: cropratio=1:1, cropratio=4:3, cropratio=16:9

    quality     Optional. WebP quality from 0 to 100.
                          Default is DIGIZAAL_DEFAULT_QUALITY.
                          Typical values: 75, 80, 85, 90.

    color       Optional. Hex background color for transparent images.
                          Examples: color=fff, color=ffffff, color=000000

              nocache     Optional. If present, the existing server-side cache file is not
                          used and the image is regenerated.

    ---------------------------------------------------------------------------
              CACHING
              ---------------------------------------------------------------------------

              Generated WebP files are written to:

        /imagecache/

              relative to the directory where this script is located.

              The cache key is based on:

        - Script cache version
                  - Source image path
                  - Source image modification time
        - Source image width and height
        - Target width and height
                  - Quality setting
                  - Source MIME type
                  - Background color setting
        - Crop ratio setting

              This means a new cache file is automatically generated when the source image
              changes, or when width, height, quality, color 
