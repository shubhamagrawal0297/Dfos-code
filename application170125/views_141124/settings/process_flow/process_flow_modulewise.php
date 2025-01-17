<?php $this->load->view("layout/header");
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
?>
<style type="text/css">
   .process-list-view {
       position: relative;
       background: white;
       padding: 19px;
       clear: both;
       width: 100%;
   }
</style>
<script type="text/javascript" src="<?=site_url();?>assets/editor/assets/javascript/dropdownmenu.js"></script>    

<link rel="stylesheet" media="screen" type="text/css" href="<?=site_url();?>assets/editor/assets/css/style.css" />
<link rel="stylesheet" media="screen" type="text/css" href="<?=site_url();?>assets/editor/assets/css/minimap.css" />

<script type="text/javascript" src="<?=site_url();?>assets/editor/assets/javascript/json2.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/assets/javascript/jquery-1.11.0.min.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/assets/javascript/ajaxfileupload.js"></script>

<link type='text/css' href='<?=site_url();?>assets/editor/assets/simplemodal/css/diagramo.css' rel='stylesheet' media='screen' />
<script type="text/javascript" src="<?=site_url();?>assets/editor/assets/simplemodal/js/jquery.simplemodal.js"></script>


<script type="text/javascript">
    "use strict";
    /*Option 1:
     *We can use window.location like this:
     * url = window.location.protocol + window.location.hostname + ":" + window.location.port + ....
     * @see http://www.w3schools.com/jsref/obj_location.asp
     * 
     * Option 2:
     * Use http://code.google.com/p/js-uri/
     **/
    var appURL = '<?=site_url();?>assets/';  
    var figureSetsURL = appURL + '/editor/lib/sets';
    var insertImageURL = appURL + '/editor/data/import/';

    function showImport(){
        var r = confirm("Current diagram will be deleted. Are you sure?");
        if(r === true){                    
            $('#import-dialog').modal(); // jQuery object; this demo
        }                
    }

    function saveCanvas(){
        var module_id = '<?= $module_id;?>';
        var canvas = document.getElementById('a');
        var imgsrc = canvas.toDataURL("image/png");
        console.log(imgsrc);
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';

        $.ajax({
            type: "POST",
            url: "<?=site_url();?>admin/settings/processFlow/ProcessFlowController/processFlowDiagramImage",
            data: { 
                imgBase64: imgsrc, module_id:module_id,'csrf_token':csrf_token
            }
        }).done(function(o) {
            console.log('saved');
            window.location.href = '<?=site_url();?>admin/processflow/modulewise/<?=$module_id?>';
        });
    }
</script>

<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/dashed.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/canvasprops.js"></script>        
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/style.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/primitives.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/ImageFrame.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/matrix.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/util.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/key.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/groups.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/stack.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/connections.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/connectionManagers.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/handles.js"></script>


<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/builder.js"></script>        
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/text.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/log.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/text.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/browserReady.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/containers.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/importer.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/main.js"></script>

<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/sets/basic/basic.js"></script>
<!-- <script type="text/javascript" src="lib/sets/experimental/experimental.js"></script>
<script type="text/javascript" src="lib/sets/network/network.js"></script>
<script type="text/javascript" src="lib/sets/secondary/secondary.js"></script>
<script type="text/javascript" src="lib/sets/statemachine/statemachine.js"></script> -->

<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/minimap.js"></script>

<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/commands/History.js"></script>

<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/commands/FigureCreateCommand.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/commands/FigureCloneCommand.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/commands/FigureTranslateCommand.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/commands/FigureRotateCommand.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/commands/FigureScaleCommand.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/commands/FigureZOrderCommand.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/commands/FigureDeleteCommand.js"></script>

<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/commands/GroupRotateCommand.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/commands/GroupScaleCommand.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/commands/GroupCreateCommand.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/commands/GroupCloneCommand.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/commands/GroupDestroyCommand.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/commands/GroupDeleteCommand.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/commands/GroupTranslateCommand.js"></script>


<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/commands/ContainerCreateCommand.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/commands/ContainerDeleteCommand.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/commands/ContainerTranslateCommand.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/commands/ContainerScaleCommand.js"></script>

<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/commands/ConnectorCreateCommand.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/commands/ConnectorDeleteCommand.js"></script>                                
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/commands/ConnectorAlterCommand.js"></script>

<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/commands/ShapeChangePropertyCommand.js"></script>

<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/commands/CanvasChangeColorCommand.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/commands/CanvasChangeSizeCommand.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/commands/CanvasFitCommand.js"></script>

<script type="text/javascript" src="<?=site_url();?>assets/editor/lib/commands/InsertedImageFigureCreateCommand.js"></script>


<script type="text/javascript" src="<?=site_url();?>assets/editor/assets/javascript/colorPicker_new.js"></script>
<link rel="stylesheet" media="screen" type="text/css" href="<?=site_url();?>assets/editor/assets/css/colorPicker_new.css" />


<body onload="init('');" id="body">


<div style="clear: both;"></div>
<div class="m-content">
   <div class="row">
      <div class="col-md-12 process-list-view">
         <div class="m-portlet m-portlet--tab">
            <div class="m-portlet__head">
                <div class="m-portlet__head-caption">
                    <div class="m-portlet__head-title">
                        <span class="m-portlet__head-icon m--hide">
                            <i class="la la-gear"></i>
                        </span>
                        <h3 class="m-portlet__head-text">
                            Create Flow Diagram
                        </h3>
                    </div>
                </div>
            </div>
            <?php /*if($flowdata): ?>
              <div class="imagediv">
                  <img src="<?=site_url();?>uploads/process_flow/document/<?=$flowdata->process_flow_file;?>" style="width: 100%;">
              </div>
            <?php else:?>
              <p>No record found
            <?php endif; */?>

            <!-- <body onload="init('');" id="body"> -->
              <div id="actions">

                <a style="text-decoration: none;" href="#" onclick="return saveCanvas();" title="Save diagram (Ctrl-S)"><img src="<?=site_url();?>assets/editor/assets/images/icon_save.jpg" border="0" width="16" height="16"/></a>
                <img class="separator" src="<?=site_url();?>assets/editor/assets/images/toolbar_separator.gif" border="0" width="1" height="16"/>
                
                <a style="text-decoration: none;" href="" title="Open diagram"><img src="<?=site_url();?>assets/editor/assets/images/icon_open.jpg" border="0" width="16" height="16"/></a>
                <img class="separator" src="<?=site_url();?>assets/editor/assets/images/toolbar_separator.gif" border="0" width="1" height="16"/>
                
                <a href="javascript:action('connector-straight');"  title="Straight connector"><img src="<?=site_url();?>assets/editor/assets/images/icon_connector_straight.gif" border="0"/></a>
                <img class="separator" src="<?=site_url();?>assets/editor/assets/images/toolbar_separator.gif" border="0" width="1" height="16"/>
                
                <a href="javascript:action('connector-jagged');" title="Jagged connector"><img src="<?=site_url();?>assets/editor/assets/images/icon_connector_jagged.gif" border="0"/></a>
                <img class="separator" src="<?=site_url();?>assets/editor/assets/images/toolbar_separator.gif" border="0" width="1" height="16"/>
                
                <a href="javascript:action('connector-organic');" title="Organic connector"><img src="<?=site_url();?>assets/editor/assets/images/icon_connector_organic.gif" border="0" alt="Organic"/></a>
                <img class="separator" src="<?=site_url();?>assets/editor/assets/images/toolbar_separator.gif" border="0" width="1" height="16"/>
                
                <a href="javascript:action('container');" title="Container (Experimental)"><img src="<?=site_url();?>assets/editor/assets/images/container.png" border="0" alt="Container"/></a>
                <img class="separator" src="<?=site_url();?>assets/editor/assets/images/toolbar_separator.gif" border="0" width="1" height="16"/>

                <a href="javascript:createFigure(figure_Text, 'assets/images/text.gif');"  title="Add text"><img  src="<?=site_url();?>assets/editor/assets/images/text.gif" border="0" height ="16"/></a>
                <img class="separator" src="<?=site_url();?>assets/editor/assets/images/toolbar_separator.gif" border="0" width="1" height="16"/>
                
                <a href="javascript:action('undo');" title="Undo (Ctrl-Z)"><img src="<?=site_url();?>assets/editor/assets/images/arrow_undo.png" border="0"/></a>
                
              </div>
            
            
              <div id="editor">
                  <div id="figures">
                      <select style="width: 120px;" onchange="setFigureSet(this.options[this.selectedIndex].value);">
                          <script>
                              "use strict";
                              for(var setName in figureSets){
                                  var set = figureSets[setName];
                                  document.write('<option value="' + setName + '">' + set['name'] + '</option>');
                              }
                          </script>
                      </select>
                      
                      <script>
                          "use strict";
                          /**Builds the figure panel*/
                          function buildPanel(){
                              //var first = true;
                              var firstPanel = true;
                              for(var setName in figureSets){                            
                                  var set = figureSets[setName];
                                  
                                  //creates the div that will hold the figures
                                  var eSetDiv = document.createElement('div');
                                  eSetDiv.setAttribute('id', setName);
                                  //eSetDiv.style.border = '1px solid green';
                                  if(firstPanel) {
                                      firstPanel = false;
                                  }
                                  else{
                                      eSetDiv.style.display = 'none';
                                  }
                                  document.getElementById('figures').appendChild(eSetDiv);
                                  
                                  //add figures to the div
                                  for(var figure in set['figures']){
                                      figure = set['figures'][figure];
                                      
                                      var figureFunctionName = 'figure_' + figure.figureFunction;                                
                                      var figureThumbURL = appURL + 'editor/lib/sets/' + setName + '/' + figure.image;
                                      
                                      var eFigure = document.createElement('img');
                                      eFigure.setAttribute('src', figureThumbURL);
                                      
                                      eFigure.addEventListener('mousedown', function (figureFunction, figureThumbURL){                                    
                                          return function(evt) {
                                              evt.preventDefault();
                                              //Log.info("editor.php:buildPanel: figureFunctionName:" + figureFunctionName);
                                              
                                              createFigure(window[figureFunction] /*we need to search for function in window namespace (as all that we have is a simple string)**/
                                                  ,figureThumbURL);
                                          };
                                      } (figureFunctionName, figureThumbURL)
                                      , false);

                                      //in case use drops the figure
                                      eFigure.addEventListener('mouseup', function (){
                                          createFigureFunction = null;    
                                          selectedFigureThumb = null;
                                          state = STATE_NONE;
                                      }
                                      , false);
                                      
                                      eFigure.style.cursor = 'pointer';
                                      eFigure.style.marginRight = '5px';
                                      eFigure.style.marginTop = '2px';
                                      
                                      eSetDiv.appendChild(eFigure);
                                  }
                              }
                          }
                          
                          buildPanel();
                          
                      </script>
                      
                  </div>
                  
                  <!--THE canvas-->
                  <div style="width: 65%; float: left; margin-left: 5%;">
                      <div  id="container" style="position: inherit !important; overflow: inherit !important;">
                          <canvas id="a" width="800" height="600">
                              Your browser does not support HTML5. Please upgrade your browser to any modern version.
                          </canvas>
                          <div id="text-editor"></div>
                          <div id="text-editor-tools"></div>
                      </div>
                  </div>
                  
                  <!--Right panel-->
                  <div id="right">
                      <center>
                          <div id="minimap">
                          </div>
                      </center>
                      <div style="" id="edit">
                      </div>
                  </div>
                  
              </div>


            <!-- </body> -->


         </div>
      </div>
   </div>
</div>
<div style="clear: both;"></div>



</body>
<?php //$this->load->view("layout/footer");?>
<!--<script type="text/javascript">
   $('#module_group_id').select2({
      placeholder:"Select Group"
   });
</script>
<script type="text/javascript">
   $("#module_group_id").on("change",function(e){
     e.preventDefault();
     var module_group_id = $(this).val();
     getModuleFromGroupFilter(module_group_id);
   });
    
   function getModuleFromGroupFilter(module_group_id)
   {
        $.ajax({
            url : site_url+"admin/settings/processFlow/ProcessFlowController/processFlowListFilter",
            type : 'GET',
            data : {module_group_id:module_group_id},
            cache: false,
            timeout: 20000,
            success : function(data) { 
               $("#FilterDiv").html(data);
            },
            error : function(request,error)
            {
                $("#loading_ajax").hide();
                return;
            }
        });

        return false;
    }

</script>
-->
<!--  flowDiagram -->
<script type="text/javascript">
    "use strict";
    function loadFill(check){
        if(check.checked === true){
            if($('#colorpickerHolder3').css('display') === 'none'){
                $('#colorSelector3').click();
            }
        }
        else{
            if($('#colorpickerHolder3').css('display') === 'block'){
                $('#colorSelector3').click();
            }
        }
    }
</script>