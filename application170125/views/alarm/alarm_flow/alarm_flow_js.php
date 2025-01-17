<script type="text/javascript">
    $(document).ready(function(){
        <?php if(!empty($alarmdata)) { ?>
        $("#newalarm").text("<?=$alarmdata->alarm_name;?>");
        <?php }?>
    });
    document.addEventListener("DOMContentLoaded", function(){
        var rightcard = false;
        var tempblock;
        var tempblock2;
        flowy(document.getElementById("canvas"), drag, release, snapping);
        function addEventListenerMulti(type, listener, capture, selector) {
            var nodes = document.querySelectorAll(selector);
            for (var i = 0; i < nodes.length; i++) {
                nodes[i].addEventListener(type, listener, capture);
            }
        }
        
        if(alarm_id){
          flowy.import(<?=$alarmdata ? $alarmdata->flowdata : "";?>);
        }

        function snapping(drag, first) {
            var grab = drag.querySelector(".grabme");
            grab.parentNode.removeChild(grab);
            var blockin = drag.querySelector(".blockin");
            blockin.parentNode.removeChild(blockin);
            
            if (drag.querySelector(".blockelemtype").value == "1") {
                
                drag.innerHTML += "<div class='AlarmPopup'><div class='blockyleft'><img src='"+imageicon_url+"assets/alarm.png' class='icon-drag'><p class='blockyname' id='newalarm'>New Alarm</p></div></div><div class='blockydiv'></div><div class='blockyinfo'>Create alarm to notify user.</div></div>";

                $("#1-icon").css("pointer-events","none");

            } else if (drag.querySelector(".blockelemtype").value == "2") {
                
                drag.innerHTML += "<div class='AlarmUserPopup'><div class='blockyleft'><img src='"+site_url+"assets/flowy-master/demo/assets/action.png' class='icon-drag'><p class='blockyname'>Action</p></div><div class='blockydiv'></div><div class='blockyinfo'>Assign user.</div></div>";

                $("#2-icon").css("pointer-events","none");

            } else if (drag.querySelector(".blockelemtype").value == "3") {
                
                drag.innerHTML += "<div class='ResourcePopup'><div class='blockyleft'><img src='"+imageicon_url+"assets/resource.png' class='icon-drag'><p class='blockyname'>Resources</p></div></div><div class='blockydiv'></div><div class='blockyinfo'>Assign Resource.</div></div>";

                $("#3-icon").css("pointer-events","none");

            } else if (drag.querySelector(".blockelemtype").value == "4") {
                
                drag.innerHTML += "<div class='ApproverPopup'><div class='blockyleft'><img src='"+site_url+"assets/image_used/validation.png' class='icon-drag'><p class='blockyname'>Approvers</p></div></div><div class='blockydiv'></div><div class='blockyinfo'>Assign Approvers.</div></div>";

                $("#3-icon").css("pointer-events","none");

            }

            return true;
        }
        function drag(block) {
            block.classList.add("blockdisabled");
            tempblock2 = block;
        }
        function release() {
            if (tempblock2) {
                tempblock2.classList.remove("blockdisabled");
            }
        }
        
        /*document.getElementById("close").addEventListener("click", function(){
           if (rightcard) {
               rightcard = false;
               document.getElementById("properties").classList.remove("expanded");
               setTimeout(function(){
                    document.getElementById("propwrap").classList.remove("itson"); 
               }, 300);
                tempblock.classList.remove("selectedblock");
           } 
        });*/
        
        document.getElementById("removeblockid").addEventListener("click", function(){
            flowy.deleteBlocks();
            $("#1-icon").css("pointer-events","visible");
            $("#2-icon").css("pointer-events","visible");
            $("#3-icon").css("pointer-events","visible");
        });

        var aclick = false;
        var noinfo = false;
        var beginTouch = function (event) {
            aclick = true;
            noinfo = false;
            if (event.target.closest(".create-flowy")) {
                noinfo = true;
            }
        }
        var checkTouch = function (event) {
            aclick = false;
        }
        var doneTouch = function (event) {
            if (event.type === "mouseup" && aclick && !noinfo) {
              if (!rightcard && event.target.closest(".block") && !event.target.closest(".block").classList.contains("dragging")) {
                    tempblock = event.target.closest(".block");
                    rightcard = true;
                    //document.getElementById("properties").classList.add("expanded");
                    //document.getElementById("propwrap").classList.add("itson");
                    tempblock.classList.add("selectedblock");
               }
            }
        }
        addEventListener("mousedown", beginTouch, false);
        addEventListener("mousemove", checkTouch, false);
        addEventListener("mouseup", doneTouch, false);
        addEventListenerMulti("touchstart", beginTouch, false, ".block");
    });
</script>