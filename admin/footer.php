<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  <style>
    /* Footer Styles */
    .footer {
      background: #000;
      /* Gradasi hitam dan biru */
      color: white;
      font-size: 14px;
      padding: 20px 0;
      margin-top: 30px;
    }

    .footer h5 {
      font-weight: bold;
      text-transform: uppercase;
      margin-bottom: 15px;
    }

    .footer p {
      margin: 0;
      line-height: 1.6;
    }

    .footer a {
      color: white;
      transition: color 0.3s ease;
    }

    .footer a:hover {
      color: #007bff;
    }

    .footer .fa {
      transition: transform 0.3s ease;
    }

    .footer .fa:hover {
      transform: scale(1.2);
    }

    /* Garis pemisah */
    .footer hr {
      background: white;
      height: 1px;
      border: none;
      margin: 20px 0;
    }

    /* Responsif */
    @media (max-width: 768px) {
      .footer .text-md-right {
        text-align: center !important;
        margin-top: 15px;
      }
    }
  </style>
</head>

<body>
  <!-- Footer -->
  <div class="footer">
    <div class="container">
      <div class="row">
        <!-- Informasi Utama -->
        <div class="col-md-6">
          <h5><?= $info_web->nama_rental; ?></h5>
          <p>
            RenTri ada website rental mobil yang menyediakan berbagai macam mobil mewah dan ganteng tentunya, Dengan pelayanan yang ramah dan profesional.
          </p>
        </div>
        <!-- Media Sosial -->
        <div class="col-md-6 text-md-right text-center">
          <h5>Ikuti Kami</h5>
          <a href="https://api.whatsapp.com/send/?phone=6288217567906&text&type=phone_number&app_absent=0" class="text-white mx-3">
            <i class="fa-brands fa-whatsapp"></i>
          </a>
          <a href="https://www.tiktok.com/@mtrisuhartono" class="text-white mx-3">
            <i class="fa-brands fa-tiktok"></i>
          </a>
          <a href="https://www.instagram.com/mtrisuhartono?igsh=MWlpajEwNGxvcTRseg==" class="text-white mx-3">
            <i class="fa-brands fa-instagram"></i>
          </a>
        </div>
      </div>
      <hr>
      <!-- Copyright -->
      <div class="row">
        <div class="col text-center">
          <p class="mb-0">Copyright &copy; <?= date('Y'); ?> <?= $info_web->nama_rental; ?> | All Rights Reserved</p>
        </div>
      </div>
    </div>
  </div>
  <!-- Optional JavaScript -->
  <script src="assets/js/jquery-3.3.1.min.js"></script>
  <script src="assets/js/bootstrap.min.js"></script>
</body>

</html>