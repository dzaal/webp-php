# webp.php — Smart PHP WebP Image Resizer

**webp.php** is a lightweight PHP/GD image resizer and WebP converter with built-in server-side caching and SEO-friendly image URLs.

It accepts local JPG, PNG, GIF and WebP images, resizes and optionally crops them, and serves the result as optimized WebP. The script is designed for classic PHP websites where you want modern WebP output without changing your whole image workflow.

Created by **Dirk Zaal / Digizaal, Amsterdam**  
Website: https://digizaal.nl

---

## Features

- Converts JPG, PNG, GIF and WebP source images to WebP
- Resizes images by width and/or height
- Optional crop ratio support, for example `1:1`, `4:3`, `16:9`
- Keeps transparent PNG/GIF images transparent where possible
- Optional background matting for transparent images
- Built-in file cache
- Browser caching with `ETag` and `Last-Modified` headers
- SEO-friendly image URLs
- Simple drop-in PHP file
- No database required
- No framework required

---

## Requirements

- PHP 8.x recommended
- PHP GD extension
- GD with WebP support enabled

You can test WebP support with:

```bash
php -r 'var_dump(function_exists("imagewebp"));'
```

Expected output:

```bash
bool(true)
```

---

## Basic usage

Place `webp.php` in your webroot or another public directory.

Example:

```html
<img src="/webp.php/product-photo.webp?width=600&image=/uploads/product-photo.jpg" alt="Product photo">
```

The visible filename `product-photo.webp` is only used for a clean, SEO-friendly URL. The actual source image is passed through the `image` parameter.

---

## URL examples

Resize to a maximum width:

```html
<img src="/webp.php/photo.webp?width=800&image=/uploads/photo.jpg" alt="">
```

Resize to a maximum height:

```html
<img src="/webp.php/photo.webp?height=500&image=/uploads/photo.jpg" alt="">
```

Resize within width and height:

```html
<img src="/webp.php/photo.webp?width=800&height=600&image=/uploads/photo.jpg" alt="">
```

Square crop:

```html
<img src="/webp.php/avatar.webp?width=400&height=400&cropratio=1:1&image=/uploads/avatar.jpg" alt="">
```

16:9 crop:

```html
<img src="/webp.php/banner.webp?width=1200&height=675&cropratio=16:9&image=/uploads/banner.jpg" alt="">
```

Set WebP quality:

```html
<img src="/webp.php/photo.webp?width=800&quality=80&image=/uploads/photo.jpg" alt="">
```

Apply a white background behind transparent images:

```html
<img src="/webp.php/logo.webp?width=400&color=ffffff&image=/uploads/logo.png" alt="">
```

Bypass cache while testing:

```html
<img src="/webp.php/photo.webp?width=800&nocache=1&image=/uploads/photo.jpg" alt="">
```

---

## Parameters

| Parameter | Required | Description |
|---|---:|---|
| `image` | yes | Local image path starting with `/` |
| `width` | no | Maximum output width in pixels |
| `height` | no | Maximum output height in pixels |
| `cropratio` | no | Crop ratio, for example `1:1`, `4:3`, `16:9` |
| `quality` | no | WebP quality from `0` to `100` |
| `color` | no | Hex background color for transparent images |
| `nocache` | no | Forces regeneration instead of reading from cache |

---

## Caching

Generated WebP files are stored in the local cache directory:

```txt
/imagecache/
```

The cache key is based on:

- Source image path
- Source image modification time
- Source image dimensions
- Output width and height
- WebP quality
- Crop ratio
- Background color
- Source MIME type

This means that changing the source image, size, crop ratio or quality automatically creates a new cached WebP file.

Browser caching is also supported through:

- `ETag`
- `Last-Modified`
- `Cache-Control`
- `Expires`

---

## SEO-friendly URLs

Instead of exposing a technical URL only, you can use a readable `.webp` filename:

```html
<img src="/webp.php/beautiful-product-name.webp?width=700&image=/uploads/original-product-image.jpg" alt="Beautiful product name">
```

The script still reads the image from:

```txt
/uploads/original-product-image.jpg
```

But the browser and search engines see a clean WebP URL.

---

## Notes about compression

The script outputs lossy WebP by default.

The default quality can be configured in the script:

```php
const DIGIZAAL_DEFAULT_QUALITY = 80;
```

Recommended values:

| Quality | Use case |
|---:|---|
| 90 | High-quality visuals |
| 80–85 | General website images |
| 70–75 | Strong compression |
| 60 or lower | Very small files, visible quality loss possible |

For most websites, `80` is a good balance between image quality and file size.

---

## Security

For safety, the `image` parameter:

- Must start with `/`
- Cannot contain `..`
- Cannot contain `<` or `>`
- Cannot contain `:` in the directory path
- Only local files under the document root are allowed

Remote image URLs are stripped back to local paths.

---

## Fallback images

The script can use fallback images for missing or invalid source images.

Example constants:

```php
const DIGIZAAL_FALLBACK_MISSING = '/share/images/error/missing.png';
const DIGIZAAL_FALLBACK_BAD = '/share/images/error/bad_request.png';
```

Change these paths to match your own website structure.

---

## Installation

1. Upload `webp.php` to your webroot.
2. Create a writable cache directory:

```bash
mkdir -p imagecache
chmod 755 imagecache
```

If your server setup requires group write permissions:

```bash
chmod 775 imagecache
```

3. Test with an existing image:

```html
<img src="/webp.php/test.webp?width=600&image=/uploads/example.jpg" alt="Test">
```

4. Open the image directly in your browser and check that the response header is:

```txt
Content-Type: image/webp
```

---

## License

This project is based on the idea of the classic Smart Image Resizer by Joe Lencioni / Shifting Pixel, but has been modernized for WebP output and PHP 8.x usage.

Suggested license: MIT, unless you want to preserve the original Creative Commons Attribution-Share Alike licensing terms from the original Smart Image Resizer project.

---

## Author

**Dirk Zaal**  
**Digizaal**  
Amsterdam, The Netherlands  
https://digizaal.nl
