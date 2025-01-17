<!DOCTYPE html>
<html>
<head>
  <title>DFOS</title>
  <style>
    
    .container {
      max-width: 1200px; /* Adjust the maximum width as needed */
      margin: 0 auto; /* Center the container horizontally */
      padding: 20px; /* Add padding inside the container */
      box-sizing: border-box; /* Include padding in the total width */
    }

    /* CSS styles for the logo */
    .header {
      display: flex;
      justify-content: space-between;
      align-items: left;
      margin-bottom: 20px;
    }
    .logo img {
      width: 100px;
      height: 100px;
    }
    .details {
      text-align: left;
    }

    /* CSS styles for the section */
    .section {
      margin-top: 20px;
    }
    .section h4 {
      text-align: left;
    }
    .section-block {
      margin-bottom: 10px;
    }
    .section-block > h3{
        text-decoration: underline;
    }
    .question-block{
        border: 1px solid #ccc;
        padding: 10px;
        margin-bottom: 5px;
    }
    .logo{
        width: 100%;
        text-align: center;
    }
  </style>
</head>
<body>
    <div class="container">
        <div class="logo">
          <img src="<?=site_url();?>assets/image_used/logo_name.png" alt="Logo">
        </div>
      <div class="header">
        <div class="details">
          <p><strong>Checksheet Name</strong> : <?=$audit_data->form_name;?></p>
          <p><strong>Audit Date</strong> : <?=$audit_data->created_at;?></p>
          <p><strong>Audited By</strong> : <?=$audit_data->audited_by;?></p>
        </div>
      </div>
      <div class="section">
        <?php
            $section_id = 0; 
            foreach($audit_answers as $ans_data):
                $multiimage = '';
                if($ans_data->fvf_sub_field_type == 'MultipleImage'):
                    $images = explode(',',$ans_data->answer);
                    foreach ($images as $image) {
                        $img_url = $this->ImageUpload->getAnswerImageUrl($image,$ans_data->created_at);
                        if($img_url):
                            $multiimage .= '<img src="'.$img_url.'" height= 100px>';
                        endif;
                    }
                    $ans_data->answer = '';
                endif;
                if(!empty($ans_data->answer_image)):
                    $images = explode(',',$ans_data->answer_image);
                    foreach ($images as $image) {
                        $img_url = $this->ImageUpload->getAnswerImageUrl($image,$ans_data->created_at);
                        if($img_url):
                            $multiimage .= '<img src="'.$img_url.'" height= 100px>';
                        endif;
                    }
                endif;
        ?>
            <div class="question-block">
                <p><strong>Question : </strong> <?=$ans_data->fvf_sub_field_name;?></p>
                <p><strong>Answer : </strong> <?=$ans_data->answer;?></p>
                <?php if(!empty($multiimage)):
                    echo $multiimage;
                endif;?>
            </div>
        <?php   
            endforeach;
        ?>
        </div>
    </div>
</body>
</html>
