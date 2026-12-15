<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Airforce Jalahalli</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <!-- <link href="assets/img/favicon.png" rel="icon"> -->
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link
    href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
    rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/animate.css/animate.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Sailor
  * Updated: Mar 10 2023 with Bootstrap v5.2.3
  * Template URL: https://bootstrapmade.com/sailor-free-bootstrap-theme/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->

  <script type="text/javascript" src="lib/jquery-1.10.2.min.js"></script>
    <!-- GLightbox (CSS is already loaded above) provides the image lightbox with next/prev navigation -->
    <script type="text/javascript" src="assets/vendor/glightbox/js/glightbox.min.js"></script>
    <style type="text/css"></style>
<style>

  h4{
    text-align: center;
  }
    .text{
        height: 600px;
        font-size: 24px;
        font-weight: bold;
        display: flex;
       justify-content: center;
       margin-top: 100px;
    }
    /* Category card thumbnail */
    .gallery-card {
        margin-bottom: 30px;
    }
    .gallery-card h4 {
        min-height: 52px;
        font-size: 18px;
    }
    .gallery-thumb {
        display: block;
        overflow: hidden;
        border: 1px solid #015ca3;
        border-radius: 6px;
        cursor: pointer;
        position: relative;
    }
    .gallery-thumb img {
        width: 100%;
        height: 220px;
        object-fit: cover;
        transition: transform .35s ease;
    }
    .gallery-thumb:hover img {
        transform: scale(1.06);
    }
    .gallery-thumb .photo-count {
        position: absolute;
        right: 8px;
        bottom: 8px;
        background: rgba(1, 92, 163, .85);
        color: #fff;
        font-size: 12px;
        padding: 2px 8px;
        border-radius: 12px;
    }
    .no-photos {
        text-align: center;
        padding: 60px 0;
        font-size: 20px;
        color: #888;
    }

</style>
</head>


<?php include 'header.php'; ?>

<body>
<div class="container my-5">

  <h2 class="text-center mb-5" style="color:#015ca3;font-weight:700;">Photo Gallery</h2>

<?php
  // ---- Dynamic category-wise gallery -------------------------------------
  // Every sub-folder inside this path becomes one category. All images inside
  // the folder are shown in the lightbox when the category is opened.
  $baseDir  = 'assets/img/mydownloads';
  $imageExt = array('jpg', 'jpeg', 'png', 'gif');

  // Optional friendly titles. Any folder not listed here gets its name
  // auto-formatted (underscores/hyphens -> spaces, title-cased).
  $titleMap = array(
      '14-11-Primary-Sports'              => 'Nursery and Pre-Primary Sports Winners',
      'Chaf_Basic_Life_support'           => 'Chaf Basic Life Support Workshop',
      'CCA_Puppet_Making'                 => 'Durga Puja Celebration : CCA Puppet Making',
      'PRE-SUBROTO'                       => 'Pre-Subroto Cup Football Championship 2025: U-17 Girls',
      'cybermun'                          => 'Cyber Hygiene MUN 2025',
      'mun_2025'                          => 'MUN 2025',
      'NCC'                               => 'NCC',
      'cca'                               => 'CCA',
      'atl_inag_2024'                     => 'ATL Inauguration',
      'meraDesh'                          => 'Meri Mati Mera Desh',
      'amritKalash'                       => 'Amrit Kalash Yatra',
      'career_counselling_2026'           => 'CAREER COUNSELLING 2026',
      'Athletics_Sports_Championship_2026' => '15TH ALL INDIA AIR FORCE SCHOOLS ATHLETICS AND SPORTS CHAMPIONSHIP 2026',
      'INVESTITURE 2026'                  => 'INVESTITURE 2026',
      'Investiture_2026'                  => 'INVESTITURE 2026',
      'investiture_2026'                  => 'INVESTITURE 2026',
  );

  // Build a natural, human-friendly title from a folder name.
  function prettyTitle($name, $map) {
      if (isset($map[$name])) {
          return $map[$name];
      }
      $t = str_replace(array('_', '-'), ' ', $name);
      $t = preg_replace('/\s+/', ' ', trim($t));
      return ucwords($t);
  }

  // URL-encode each path segment (keeps "/") so folder or file names that
  // contain spaces or special characters still load in the browser.
  function encodePath($path) {
      $parts = explode('/', $path);
      foreach ($parts as $i => $p) {
          $parts[$i] = rawurlencode($p);
      }
      return implode('/', $parts);
  }

  // Collect category folders.
  $categories = array();
  if (is_dir($baseDir)) {
      foreach (glob($baseDir . '/*', GLOB_ONLYDIR) as $dir) {
          $folder = basename($dir);

          // Gather images in this folder (case-insensitive extension match).
          $images = array();
          foreach (scandir($dir) as $file) {
              if ($file === '.' || $file === '..') {
                  continue;
              }
              $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
              if (in_array($ext, $imageExt, true)) {
                  $images[] = $file;
              }
          }
          if (empty($images)) {
              continue; // skip empty folders
          }

          // Natural sort so a1, a2 ... a10 line up correctly.
          natcasesort($images);
          $images = array_values($images);

          $categories[] = array(
              'folder' => $folder,
              'title'  => prettyTitle($folder, $titleMap),
              'images' => $images,
              'mtime'  => filemtime($dir),
          );
      }
  }

  // Show newest categories first.
  usort($categories, function ($a, $b) {
      return $b['mtime'] - $a['mtime'];
  });

  // $galleryData holds, per category, the full list of images that the
  // lightbox will page through with the next / previous arrows.
  $galleryData = array();

  if (empty($categories)) {
      echo '<div class="no-photos">No photos available yet.</div>';
  } else {
      echo '<div class="row">';
      $g = 0;
      foreach ($categories as $cat) {
          $g++;
          $group   = 'cat_' . $g;
          $folder  = $cat['folder'];
          $title   = htmlspecialchars($cat['title'], ENT_QUOTES);
          $images  = $cat['images'];
          $count   = count($images);
          $thumb   = encodePath($baseDir . '/' . $folder . '/' . $images[0]);

          // Build the ordered image set for this category's lightbox.
          $set = array();
          foreach ($images as $img) {
              $set[] = array(
                  'href'  => encodePath($baseDir . '/' . $folder . '/' . $img),
                  'title' => $cat['title'],
              );
          }
          $galleryData[$group] = $set;
?>
  <div class="col-12 col-sm-6 col-md-4 gallery-card">
      <h4 class="mb-3"><?php echo $title; ?></h4>
      <a class="gallery-thumb" href="javascript:;" data-group="<?php echo $group; ?>"
         title="<?php echo $title; ?>">
          <img src="<?php echo htmlspecialchars($thumb, ENT_QUOTES); ?>" alt="<?php echo $title; ?>">
          <span class="photo-count"><i class="bi bi-images"></i> <?php echo $count; ?></span>
      </a>
  </div>
<?php
      }
      echo '</div>'; // .row
  }
?>

</div>

<script type="text/javascript">
  // Each category's full image list, keyed by group id.
  var galleryData = <?php echo json_encode($galleryData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;

  document.addEventListener('DOMContentLoaded', function () {
      var activeLightbox = null;

      var thumbs = document.querySelectorAll('.gallery-thumb');
      for (var t = 0; t < thumbs.length; t++) {
          thumbs[t].addEventListener('click', function (e) {
              e.preventDefault();

              var key   = this.getAttribute('data-group');
              var items = galleryData[key];
              if (!items || !items.length) { return; }

              // Build GLightbox elements for this category.
              var elements = items.map(function (img) {
                  return {
                      href        : img.href,
                      type        : 'image',
                      description : img.title
                  };
              });

              // Clean up any previously opened gallery.
              if (activeLightbox) {
                  activeLightbox.destroy();
              }

              activeLightbox = GLightbox({
                  elements        : elements,
                  loop            : true,   // wrap from last back to first
                  touchNavigation : true,
                  keyboardNavigation: true
              });
              activeLightbox.open();
          });
      }
  });
</script>

<?php include 'footer.php'; ?>
</body>
</html>
