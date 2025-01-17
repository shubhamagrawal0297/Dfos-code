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

    //flowy.import(flowdata);

    /*flowy.import({"html":"\n<div class=\"blockelem noselect block\" style=\"left: 329px; top: 49.25px;\">\n<input type=\"hidden\" name=\"blockelemtype\" class=\"blockelemtype\" value=\"1\">\n\n\n<input type=\"hidden\" name=\"blockid\" class=\"blockid\" value=\"0\"><div class=\"AlarmPopup\"><div class=\"blockyleft\"><img src=\"http://localhost/TechFiles_product/TechFiles/assets/flowy-master/demo/assets/alarm.png\" class=\"icon-drag\"><p class=\"blockyname\">New Alarm</p></div></div><div class=\"blockydiv\"></div><div class=\"blockyinfo\">Create alarm to notify user to audit</div><div class=\"indicator invisible\" style=\"left: 154px; top: 106px;\"></div></div><div class=\"blockelem noselect block selectedblock\" style=\"left: 160px; top: 235.25px;\">\n<input type=\"hidden\" name=\"blockelemtype\" class=\"blockelemtype\" value=\"2\">\n\n\n<input type=\"hidden\" name=\"blockid\" class=\"blockid\" value=\"1\"><div class=\"AlarmUserPopup\"><div class=\"blockyleft\"><img src=\"http://localhost/TechFiles_product/TechFiles/assets/flowy-master/demo/assets/users.png\" class=\"icon-drag\"><p class=\"blockyname\">Users</p></div><div class=\"blockydiv\"></div><div class=\"blockyinfo\">When <span>Action 1</span> is performed</div></div></div><div class=\"arrowblock\" style=\"left: 314px; top: 155.25px;\"><input type=\"hidden\" class=\"arrowid\" value=\"1\"><svg preserveAspectRatio=\"none\" fill=\"none\" xmlns=\"http://www.w3.org/2000/svg\"><path d=\"M174 0L174 40L5 40L5 80\" stroke=\"#C5CCD0\" stroke-width=\"2px\"></path><path d=\"M0 75H10L5 80L0 75Z\" fill=\"#C5CCD0\"></path></svg></div><div class=\"blockelem noselect block\" style=\"left: 498px; top: 235.25px;\">\n<input type=\"hidden\" name=\"blockelemtype\" class=\"blockelemtype\" value=\"3\">\n\n\n<input type=\"hidden\" name=\"blockid\" class=\"blockid\" value=\"2\"><div class=\"ResourcePopup\"><div class=\"blockyleft\"><img src=\"http://localhost/TechFiles_product/TechFiles/assets/flowy-master/demo/assets/resource.png\" class=\"icon-drag\"><p class=\"blockyname\">Resources</p></div></div><div class=\"blockydiv\"></div><div class=\"blockyinfo\">When <span>10 seconds</span> have passed</div></div><div class=\"arrowblock\" style=\"left: 468px; top: 155.25px;\"><input type=\"hidden\" class=\"arrowid\" value=\"2\"><svg preserveAspectRatio=\"none\" fill=\"none\" xmlns=\"http://www.w3.org/2000/svg\"><path d=\"M20 0L20 40L189 40L189 80\" stroke=\"#C5CCD0\" stroke-width=\"2px\"></path><path d=\"M184 75H194L189 80L184 75Z\" fill=\"#C5CCD0\"></path></svg></div>","blockarr":[{"parent":-1,"childwidth":656,"id":0,"x":488,"y":102.25,"width":318,"height":106},{"childwidth":0,"parent":0,"id":1,"x":319,"y":288.25,"width":318,"height":106},{"childwidth":0,"parent":0,"id":2,"x":657,"y":288.25,"width":318,"height":106}],"blocks":[{"id":0,"parent":-1,"data":[{"name":"blockelemtype","value":"1"},{"name":"blockid","value":"0"}],"attr":[{"class":"blockelem noselect block"},{"style":"left: 329px; top: 49.25px;"}]},{"id":1,"parent":0,"data":[{"name":"blockelemtype","value":"2"},{"name":"blockid","value":"1"}],"attr":[{"class":"blockelem noselect block selectedblock"},{"style":"left: 160px; top: 235.25px;"}]},{"id":2,"parent":0,"data":[{"name":"blockelemtype","value":"3"},{"name":"blockid","value":"2"}],"attr":[{"class":"blockelem noselect block"},{"style":"left: 498px; top: 235.25px;"}]}]});*/    

    function snapping(drag, first) {
        var grab = drag.querySelector(".grabme");
        grab.parentNode.removeChild(grab);
        var blockin = drag.querySelector(".blockin");
        blockin.parentNode.removeChild(blockin);
        if (drag.querySelector(".blockelemtype").value == "1") {
            drag.innerHTML += "<div class='AlarmPopup'><div class='blockyleft'><img src='"+imageicon_url+"assets/alarm.png' class='icon-drag'><p class='blockyname'>New Alarm</p></div></div><div class='blockydiv'></div><div class='blockyinfo'>Create alarm to notify user to audit</div></div>";
        } else if (drag.querySelector(".blockelemtype").value == "2") {
            drag.innerHTML += "<div class='AlarmUserPopup'><div class='blockyleft'><img src='"+imageicon_url+"assets/users.png' class='icon-drag'><p class='blockyname'>Users</p></div><div class='blockydiv'></div><div class='blockyinfo'>When <span>Action 1</span> is performed</div></div>";
        } else if (drag.querySelector(".blockelemtype").value == "3") {
            drag.innerHTML += "<div class='ResourcePopup'><div class='blockyleft'><img src='"+imageicon_url+"assets/resource.png' class='icon-drag'><p class='blockyname'>Resources</p></div></div><div class='blockydiv'></div><div class='blockyinfo'>When <span>10 seconds</span> have passed</div></div>";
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
    
    document.getElementById("close").addEventListener("click", function(){
       if (rightcard) {
           rightcard = false;
           document.getElementById("properties").classList.remove("expanded");
           setTimeout(function(){
                document.getElementById("propwrap").classList.remove("itson"); 
           }, 300);
            tempblock.classList.remove("selectedblock");
       } 
    });

    document.getElementById("removeblock").addEventListener("click", function(){
     flowy.deleteBlocks();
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
                document.getElementById("propwrap").classList.add("itson");
                tempblock.classList.add("selectedblock");
           }
        }
    }
    addEventListener("mousedown", beginTouch, false);
    addEventListener("mousemove", checkTouch, false);
    addEventListener("mouseup", doneTouch, false);
    addEventListenerMulti("touchstart", beginTouch, false, ".block");
});