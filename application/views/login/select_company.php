<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
      crossorigin="anonymous"
    />
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
      crossorigin="anonymous"
    ></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <title><?= APP_TITLE; ?> | Dashboard</title>
    <link rel="shortcut icon" href="<?=site_url() . 'assets/image_used/logo_login.png';?>" />
    <style>
      @import url('https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');

      body{
        font-family: "Poppins", sans-serif !important;
      }
      .company-div{
        cursor: pointer;
      }
    </style>
  </head>
  <body class="bg-[#FFFFFF]"> <!--F4F5FA-->
    <!-- Header -->
    <header
      class="w-full h-[75px] bg-gray-200 flex items-center justify-between px-[7px] lg:px-[20px]"
    >
      <div class="flex items-center">
        <div>
          <img src="<?=site_url() . 'assets/image_used/logo_login.png';?>" alt="" class="w-[40px]" />
        </div>
        <div
          class="text-[#45464E] font-semibold text-[12px] md:text-[16px] xl:text-[20px] ml-[20px]"
        >
          Welcome, <?=$username;?>
        </div>
      </div>
      <a href="<?= site_url('logout'); ?>"
        class="bg-[#B50000] text-white border-none rounded-[2px] text-[14px] font-medium px-[20px] py-[8px]"
      >
        Log Out
      </a>
    </header>

    <div>
      <!-- hero -->

      <div
        class="bg-white w-full rounded-[5px] pt-[10px] lg:py-[15px] h-[500px]">
        <div
          class="text-[#45464E] font-semibold text-[12px] md:text-[14px] xl:text-[16px] mx-[5px] lg:mx-[10px] lg:mx-[25px]"
        >
          Select Company
        </div>
        <div
          class="w-full mt-[7px] lg:mt-[15px] mb-[10px] lg:mb-[20px] px-[5px] lg:px-[10px]"
        >
          <hr class="border-[1px] border-solid border-[#F1F3F9]" />
        </div>
        <div
          class="grid grid-cols-1 md:grid-cols-2 gap-4 mx-[10px] xl:mx-[20px] pb-[100px]"
        >
        <?php 
          foreach ($companies as $company): 
              $company_logo = site_url() . "assets/image_used/logo_login.png";
              if ($company->company_logo):
                  $company_logo_url = IMAGES_UPLOAD_DISPLAY_PATH . "company_logos/" . $company->company_logo;
                  if (file_exists($company_logo_url)):
                      $company_logo = site_url() . $company_logo_url;
                  endif;
              endif;
        ?>
          <div class="border-[1px] border-solid border-[#F1F3F9] flex items-center rounded-[10px] px-[5px] lg:px-[10px] py-[7px] lg:py-[12px] min-h-[100px] max-h-[200px] shadow-md company-div"
            onclick="window.location.href = '<?= site_url(); ?>admin/user/outlook/OutlookLoginController/selectCompanyStore/<?= $company->company_id; ?>/<?= $company->user_id; ?>'">
            <img src="<?= $company_logo; ?>" alt="" class="w-[60px]" />
            <div class="">
              <div class="flex ml-[10px]">
                <div class="text-[12px] xl:text-[14px] text-[#33343A]">
                <?= $company->company_name; ?>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
        </div>
      </div>
    </div>
    <!-- footer -->
    <div class="w-[100%] h-[75px] text-[#45464E] text-[14px] fixed bottom-0 bg-gray-200 flex items-center justify-center text-center font-medium">
      Copyright © <?=date('Y');?> All Right Reserved | Designed & Developed by NRV DesignX
      Pvt Ltd
    </div>
  </body>
</html>