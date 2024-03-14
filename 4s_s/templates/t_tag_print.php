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
        height: 30mm;
        width: 30mm;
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
        margin-top: 20px !important;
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
    $line = explode(" - ", $row["loc_code"])[0];
    $area = explode(" - ", $row["loc_code"])[1];
    ?>
    <div class="qr-container">
      <div class="h1 font-weight-bold text-center">TAGGING</div>
      <div class="card">
        <div class="card-body">
          <h3 class="text-center">Area Problem</h3>
          <div class="row mx-2">
            <div class="col-8">
              <table class="h4">
                <tr class="py-5">
                  <td>Line</td>
                  <td>&nbsp;:&nbsp;</td>
                  <td><?= $line ?></td>
                </tr>
                <tr>
                  <td></td>
                  <td></td>
                  <td></td>
                </tr>
                <tr>
                  <td>Area</td>
                  <td>&nbsp;:&nbsp;</td>
                  <td><?= $area ?></td>
                </tr>
                <tr>
                  <td></td>
                  <td></td>
                  <td></td>
                </tr>
                <tr>
                  <td>Tanggal</td>
                  <td>&nbsp;:&nbsp;</td>
                  <td><?= $row["date1"] ?></td>
                </tr>
                <tr>
                  <td></td>
                  <td></td>
                  <td></td>
                </tr>
                <tr>
                  <td>Penemu</td>
                  <td>&nbsp;:&nbsp;</td>
                  <td><?= $row["finder"] ?></td>
                </tr>
              </table>
            </div>
            <div class="col-4">
              <div class="card">
                <div class="card-body">
                  <h5 class="text-center">No</h5>
                  <div class="d-flex justify-content-center">
                    <?php
                    $encode_data = $row["docno"];
                    $qrcode_url = "http://5.181.217.2/qas/aisin/4s_s/?action=api_tag_dtl&id=mach&id1=$encode_data";
                    ?>
                    <img class='qrcode' src='qrcode.php?data=<?php echo urlencode($qrcode_url); ?>'>
                  </div>
                  <h5 class="text-center font-weight-bold"><?= $row["docno"] ?></h5>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="card-footer">
          <h5 class="text-center font-weight-bold">Temuan Problem</h5>
          <div class="mx-3">
            <h5 class="text-justify"><?= nl2br($row["abnormal"]) ?></h5>
          </div>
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