<html>

<head>
  <?php include "common/t_css.php"; ?>
  <link href="vendors/ega/css/styles.css" rel="stylesheet" type="text/css" />
  <style>
    body {
      width: 100%;
      height: 100%;
      margin: 0 !important;
      padding: 0 !important;
      background-color: #FAFAFA;
      font: 12pt "Tahoma";
    }

    * {
      box-sizing: border-box;
      -moz-box-sizing: border-box;
    }

    .page {
      width: 210mm;
      min-height: 297mm;
      padding: 20mm;
      margin: 10mm auto;
      border: 1px #D3D3D3 solid;
      border-radius: 5px;
      background: white;
      box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
    }

    .subpage {
      padding: 1cm;
      border: 5px red solid;
      height: 257mm;
      outline: 2cm #FFEAEA solid;
    }

    .height {
      height: 130px;
    }

    @page {
      size: A5;
      margin-top: 0px !important;
    }

    @media print {

      html,
      body {
        width: 217mm;
        /* height: 210mm; */
        margin-top: 0 !important;
        padding-top: 0 !important;
      }

      .page {
        margin-top: 0 !important;
        padding-top: 0 !important;
        border: initial;
        border-radius: initial;
        width: initial;
        min-height: initial;
        box-shadow: initial;
        background: initial;
        page-break-after: always;
      }

      .qrcode {
        height: 130mm;
        width: 130mm;
      }

      .qrcode-text {
        font-size: 1.5rem;
        line-height: 1.5rem;
      }

      .qr-container {
        width: 217mm;
        /* height: 210mm; */
        margin-left: 10px;
        margin-top: 7rem;
        /* display: flex; */
        justify-content: center;
        align-items: center;
      }

      .p_break {
        margin-top: 10px !important;
        page-break-after: always !important;
      }
    }
  </style>
</head>

<body>
  <?php
  $i = 0;
  foreach ($list_tag as $row) {
    if ($i > 0) {
      echo "<div class='p_break'></div>";
    }
    ?>
    <div class="qr-container">
      <div class="card">
        <div class="card-body text-center">
          <h3>PT. AISIN INDONESIA AUTOMOTIVE</h3>
          <h1 class="font-weight-bold">ABNORMALITY TAG</h1>
          <?php
          $encode_data = $row["docno"];
          $qrcode_url = "http://5.181.217.2/qas/aisin/4s_s/?action=api_tag_dtl&id=".$row["no_tag"];
          ?>
          <img class='qrcode' src='qrcode.php?data=<?php echo urlencode($qrcode_url); ?>'>
          <h3>NOMOR TAG</h3>
          <h2 class="font-weight-bold"><?= $row["no_tag"] . " " . $row["suffix1"] ?></h2>
        </div>
      </div>
    </div>
    <?php
    $i++;
  }
  ?>

  <script>
    document.addEventListener("DOMContentLoaded", () => {
      window.print();
    });
  </script>
</body>

</html>