<?php
$this->load->view("layout/header_dfd");
?>
<!-- <div class="m-content"> -->
<div id="allSampleContent" class="p-4 w-full" style="margin-top:6%;background-color: white;">
<?php $this->load->view("layout/flash_messages"); ?>  
<div id="sample">
    <form id="dfdForm" method="post" action="<?= site_url('admin/formviaform/sub/form/save-dfd'); ?>">
      <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
      <input type="hidden" name="form_id" value="<?= $form_id; ?>">
      <div style="width:100%;padding-bottom:4%" class="mb-2">
        <h3 class="float-left mt-3">PFD Diagram</h3>
        <a href="<?=site_url()?>admin/formviaform/gui/flow-new/view-controls/<?= $form_id; ?>" class="btn-export btn btn-warning mt-2 mr-2 float-right" title="Go Back">Back</a>
        <button class="btn-export btn btn-danger mt-2 mr-2 float-right" id="deleteButton" onclick="deleteData()" disabled="" title="Delete (Delete)"><i class="fa fa-trash"></i></button>
        <button class="btn-export btn btn-info mt-2 mr-2 float-right" id="undoButton" type="button" onclick="myDiagram.commandHandler.redo()" title="Redo (Ctrl + Y)"><i class="fa note-icon-redo"></i></button>
        <button class="btn-export btn btn-info mt-2 mr-2 float-right" id="undoButton" type="button" onclick="myDiagram.commandHandler.undo()" title="Undo (Ctrl + Z)"><i class="fa note-icon-undo"></i></button>
        <button class="btn-export btn btn-primary mt-2 mr-2 float-right" id="SaveButton" onclick="save()" disabled="" title="Save">Save</button>

        <!-- <button onclick="load()">Load</button> -->
      </div>
      <div style="width: 100%; display: flex; justify-content: space-between">
        <div id="myPaletteDiv" style="width: 200px; margin-right: 2px; background-color: white; border: 1px solid black; position: relative; -webkit-tap-highlight-color: rgba(255, 255, 255, 0); cursor: auto;">
          <canvas id="canvas_palette" tabindex="0" width="103" height="618" style="position: absolute; top: 100px; left: 0px; z-index: 2; user-select: none; touch-action: none; width: 103px; height: 618px; cursor: auto;"></canvas>
          <div style="position: absolute; overflow: auto; width: 103px; height: 618px; z-index: 1;">
            <div style="position: absolute; width: 1px; height: 1px;"></div>
          </div>
        </div>
        <div id="myDiagramDiv" style="flex-grow: 1; height: 620px; border: 0.5px solid black; position: relative; -webkit-tap-highlight-color: rgba(255, 255, 255, 0); cursor: auto;font-weight:normal;font-style:oblique">
          <canvas id="canvas_diagram" tabindex="0" width="947" height="618" style="position: absolute; top: 0px; left: 0px; z-index: 2; user-select: none; touch-action: none; width: 947px; height: 618px; cursor: auto;"></canvas>
          <div style="position: absolute; overflow: auto; width: 947px; height: 618px; z-index: 1;">
            <div style="position: absolute; width: 1px; height: 1px;"></div>
          </div>
        </div>
      </div>

      <div>
        <textarea name="diagram_data" style="display:none" id="mySavedModel" style="width:100%;height:300px"><?= $diagramData ? $diagramData : '{ "class": "go.GraphLinksModel",
                            "linkFromPortIdProperty": "fromPort",
                            "linkToPortIdProperty": "toPort",
                            "nodeDataArray": [
                          ],
                            "linkDataArray": [
                          ]}
                        '; ?>
                    </textarea>
      </div>
    </form>
  </div>
</div>
<!-- </div> -->
<?php
$this->load->view("layout/footer");
?>
<script src="<?=site_url();?>assets/flowchart/go.js"></script>
<script src="<?=site_url();?>assets/flowchart/Figures.js"></script>
<script id="code">
  function init() {
    // Since 2.2 you can also author concise templates with method chaining instead of GraphObject.make
    // For details, see https://gojs.net/latest/intro/buildingObjects.html
    const $ = go.GraphObject.make; // for conciseness in defining templates

    myDiagram =
      new go.Diagram("myDiagramDiv", // must name or refer to the DIV HTML element
        {
          grid: $(go.Panel, "Grid",
            $(go.Shape, "LineH", {
              stroke: "lightgray",
              strokeWidth: 0.5
            }),
            $(go.Shape, "LineH", {
              stroke: "gray",
              strokeWidth: 0.5,
              interval: 10
            }),
            $(go.Shape, "LineV", {
              stroke: "lightgray",
              strokeWidth: 0.5
            }),
            $(go.Shape, "LineV", {
              stroke: "gray",
              strokeWidth: 0.5,
              interval: 10
            })
          ),
          "draggingTool.dragsLink": true,
          "draggingTool.isGridSnapEnabled": true,
          "linkingTool.isUnconnectedLinkValid": true,
          "linkingTool.portGravity": 20,
          "relinkingTool.isUnconnectedLinkValid": true,
          "relinkingTool.portGravity": 20,
          "relinkingTool.fromHandleArchetype": $(go.Shape, "Diamond", {
            segmentIndex: 0,
            cursor: "pointer",
            desiredSize: new go.Size(8, 8),
            fill: "tomato",
            stroke: "darkred"
          }),
          "relinkingTool.toHandleArchetype": $(go.Shape, "Diamond", {
            segmentIndex: -1,
            cursor: "pointer",
            desiredSize: new go.Size(8, 8),
            fill: "darkred",
            stroke: "tomato"
          }),
          "linkReshapingTool.handleArchetype": $(go.Shape, "Diamond", {
            desiredSize: new go.Size(7, 7),
            fill: "lightblue",
            stroke: "deepskyblue"
          }),
          "rotatingTool.handleAngle": 270,
          "rotatingTool.handleDistance": 30,
          "rotatingTool.snapAngleMultiple": 15,
          "rotatingTool.snapAngleEpsilon": 15,
          "undoManager.isEnabled": true,
        });

    // when the document is modified, add a "*" to the title and enable the "Save" button
    myDiagram.addDiagramListener("Modified", e => {
      var button = document.getElementById("SaveButton");
      if (button) button.disabled = !myDiagram.isModified;
      var idx = document.title.indexOf("*");
      if (myDiagram.isModified) {
        if (idx < 0) document.title += "*";
      } else {
        if (idx >= 0) document.title = document.title.slice(0, idx);
      }
    });
    //#Custom - Add event when any object is clicked - so that delete button will be enabled
    myDiagram.addDiagramListener("ObjectSingleClicked", e => {
      var deleteButton = document.getElementById("deleteButton");
      deleteButton.disabled = false;
    });
    //#Custom - Add event when any negative space is clicked - so that delete button will be disabled
    myDiagram.addDiagramListener("BackgroundSingleClicked", e => {
      var deleteButton = document.getElementById("deleteButton");
      deleteButton.disabled = true;
    });
    myDiagram.addDiagramListener("ExternalObjectsDropped", function(e) {
      var nodes = e.diagram.selection; // Get the pasted nodes
      nodes.each(function(node) {
        // Access the node data and update its size
        myDiagram.model.setDataProperty(node.data, "size", "100 100");
        var deleteButton = document.getElementById("deleteButton");
        deleteButton.disabled = false;
      });
    });

    // Define a function for creating a "port" that is normally transparent.
    // The "name" is used as the GraphObject.portId, the "spot" is used to control how links connect
    // and where the port is positioned on the node, and the boolean "output" and "input" arguments
    // control whether the user can draw links from or to the port.
    function makePort(name, spot, output, input) {
      // the port is basically just a small transparent circle
      return $(go.Shape, "Circle", {
        fill: null, // not seen, by default; set to a translucent gray by showSmallPorts, defined below
        stroke: null,
        desiredSize: new go.Size(7, 7),
        alignment: spot, // align the port on the main Shape
        alignmentFocus: spot, // just inside the Shape
        portId: name, // declare this object to be a "port"
        fromSpot: spot,
        toSpot: spot, // declare where links may connect at this port
        fromLinkable: output,
        toLinkable: input, // declare whether the user may draw links to/from here
        cursor: "pointer" // show a different cursor to indicate potential link point
      });
    }

    var nodeSelectionAdornmentTemplate =
      $(go.Adornment, "Auto",
        $(go.Shape, {
          fill: null,
          stroke: "deepskyblue",
          strokeWidth: 1.5,
          strokeDashArray: [4, 2]
        }),
        $(go.Placeholder)
      );

    var nodeResizeAdornmentTemplate =
      $(go.Adornment, "Spot", {
          locationSpot: go.Spot.Right
        },
        $(go.Placeholder),
        $(go.Shape, {
          alignment: go.Spot.TopLeft,
          cursor: "nw-resize",
          desiredSize: new go.Size(6, 6),
          fill: "lightblue",
          stroke: "deepskyblue"
        }),
        $(go.Shape, {
          alignment: go.Spot.Top,
          cursor: "n-resize",
          desiredSize: new go.Size(6, 6),
          fill: "lightblue",
          stroke: "deepskyblue"
        }),
        $(go.Shape, {
          alignment: go.Spot.TopRight,
          cursor: "ne-resize",
          desiredSize: new go.Size(6, 6),
          fill: "lightblue",
          stroke: "deepskyblue"
        }),

        $(go.Shape, {
          alignment: go.Spot.Left,
          cursor: "w-resize",
          desiredSize: new go.Size(6, 6),
          fill: "lightblue",
          stroke: "deepskyblue"
        }),
        $(go.Shape, {
          alignment: go.Spot.Right,
          cursor: "e-resize",
          desiredSize: new go.Size(6, 6),
          fill: "lightblue",
          stroke: "deepskyblue"
        }),

        $(go.Shape, {
          alignment: go.Spot.BottomLeft,
          cursor: "se-resize",
          desiredSize: new go.Size(6, 6),
          fill: "lightblue",
          stroke: "deepskyblue"
        }),
        $(go.Shape, {
          alignment: go.Spot.Bottom,
          cursor: "s-resize",
          desiredSize: new go.Size(6, 6),
          fill: "lightblue",
          stroke: "deepskyblue"
        }),
        $(go.Shape, {
          alignment: go.Spot.BottomRight,
          cursor: "sw-resize",
          desiredSize: new go.Size(6, 6),
          fill: "lightblue",
          stroke: "deepskyblue"
        })
      );

    var nodeRotateAdornmentTemplate =
      $(go.Adornment, {
          locationSpot: go.Spot.Center,
          locationObjectName: "ELLIPSE"
        },
        $(go.Shape, "Ellipse", {
          name: "ELLIPSE",
          cursor: "pointer",
          desiredSize: new go.Size(7, 7),
          fill: "lightblue",
          stroke: "deepskyblue"
        }),
        $(go.Shape, {
          geometryString: "M3.5 7 L3.5 30",
          isGeometryPositioned: true,
          stroke: "deepskyblue",
          strokeWidth: 1.5,
          strokeDashArray: [4, 2]
        })
      );

    myDiagram.nodeTemplate =
      $(go.Node, "Spot", {
          locationSpot: go.Spot.Center
        },
        new go.Binding("location", "loc", go.Point.parse).makeTwoWay(go.Point.stringify), {
          selectable: true,
          selectionAdornmentTemplate: nodeSelectionAdornmentTemplate
        }, {
          resizable: true,
          resizeObjectName: "PANEL",
          resizeAdornmentTemplate: nodeResizeAdornmentTemplate
        }, {
          rotatable: true,
          rotateAdornmentTemplate: nodeRotateAdornmentTemplate
        },
        { 
          click: function(e, obj) 
          { 
            //addNodeToDiagram(obj.part.data); 
          } 
        },
        { // this tooltip shows the name and picture of the kitten
            toolTip:
              $("ToolTip",
                $(go.Panel, "Vertical",
                  $(go.Shape, { margin: 3,stroke: "#919191"},
                    new go.Binding("figure"),new go.Binding("fill")),
                  $(go.TextBlock, { 
                      textAlign: "center",
                      stroke: "#919191",
                      margin:5,
                      minSize: new go.Size(10, NaN), 
                    },
                    new go.Binding("text").makeTwoWay())
                )
              )  // end Adornment
          },
        new go.Binding("angle").makeTwoWay(),
        // the main object is a Panel that surrounds a TextBlock with a Shape
        $(go.Panel, "Auto", {
            name: "PANEL"
          },
          new go.Binding("desiredSize", "size", go.Size.parse).makeTwoWay(go.Size.stringify),
          $(go.Shape, "Rectangle", // default figure
            {
              portId: "", // the default port: if no spot on link data, use closest side
              fromLinkable: true,
              toLinkable: true,
              cursor: "pointer",
              fill: "white", // default color
              strokeWidth: 2,
              stretch: go.GraphObject.Fill 
            },
            new go.Binding("figure"),
            new go.Binding("fill")),
          $(go.TextBlock, {
              font: "normal 12px Helvetica, Arial, sans-serif",
              margin: 3,
              maxSize: new go.Size(160, NaN),
              wrap: go.TextBlock.WrapFit,
              editable: true
            },
            new go.Binding("text").makeTwoWay())
        ),
        // four small named ports, one on each side:
        makePort("T", go.Spot.Top, false, true),
        makePort("L", go.Spot.Left, true, true),
        makePort("R", go.Spot.Right, true, true),
        makePort("B", go.Spot.Bottom, true, false), 
        { // handle mouse enter/leave events to show/hide the ports
          mouseEnter: (e, node) => showSmallPorts(node, true),
          mouseLeave: (e, node) => showSmallPorts(node, false)
        },
        { movable: true }
      );

    function addNodeToDiagram(data) {
      var node = myDiagram.model.copyNodeData(data); // Clone the node data
      node.loc = "0 0 "; //Set the node position to center
      node.size = "100 100"; // Increase the node's width
      myDiagram.model.addNodeData(node); // Add the node to the diagram
    }
    function showSmallPorts(node, show) {
      node.ports.each(port => {
        if (port.portId !== "") { // don't change the default port, which is the big shape
          port.fill = show ? "rgba(0,0,0,.3)" : null;
        }
      });
    }

    var linkSelectionAdornmentTemplate =
      $(go.Adornment, "Link",
        $(go.Shape,
          // isPanelMain declares that this Shape shares the Link.geometry
          {
            isPanelMain: true,
            fill: null,
            stroke: "deepskyblue",
            strokeWidth: 0
          }) // use selection object's strokeWidth
      );

    myDiagram.linkTemplate =
      $(go.Link, // the whole link panel
        {
          selectable: true,
          selectionAdornmentTemplate: linkSelectionAdornmentTemplate
        }, {
          relinkableFrom: true,
          relinkableTo: true,
          reshapable: true
        }, {
          routing: go.Link.AvoidsNodes,
          curve: go.Link.JumpOver,
          corner: 5,
          toShortLength: 4
        },
        new go.Binding("points").makeTwoWay(),
        $(go.Shape, // the link path shape
          {
            isPanelMain: true,
            strokeWidth: 2
          }),
        $(go.Shape, // the arrowhead
          {
            toArrow: "Standard",
            stroke: null
          }),
        $(go.Panel, "Auto",
          new go.Binding("visible", "isSelected").ofObject(),
          $(go.Shape, "RoundedRectangle", // the link shape
            {
              fill: "#F8F8F8",
              stroke: null
            }),
          $(go.TextBlock, {
              textAlign: "center",
              font: "12px helvetica, arial, sans-serif",
              stroke: "#919191",
              margin: 2,
              minSize: new go.Size(10, NaN),
              editable: true
            },
            new go.Binding("text").makeTwoWay())
        )
      );

    load(); // load an initial diagram from some JSON text

    // initialize the Palette that is on the left side of the page
    myPalette =
      new go.Palette("myPaletteDiv", // must name or refer to the DIV HTML element
        {
          maxSelectionCount: 1,
          nodeTemplateMap: myDiagram.nodeTemplateMap, // share the templates used by myDiagram
          linkTemplate: // simplify the link template, just in this Palette
            $(go.Link, { // because the GridLayout.alignment is Location and the nodes have locationSpot == Spot.Center,
                // to line up the Link in the same manner we have to pretend the Link has the same location spot
                locationSpot: go.Spot.Center,
                selectionAdornmentTemplate: $(go.Adornment, "Link", {
                    locationSpot: go.Spot.Center
                  },
                  $(go.Shape, {
                    isPanelMain: true,
                    fill: null,
                    stroke: "deepskyblue",
                    strokeWidth: 0
                  }),
                  $(go.Shape, // the arrowhead
                    {
                      toArrow: "Standard",
                      stroke: null
                    })
                )
              }, {
                routing: go.Link.AvoidsNodes,
                curve: go.Link.JumpOver,
                corner: 5,
                toShortLength: 4
              },
              new go.Binding("points"),
              $(go.Shape, // the link path shape
                {
                  isPanelMain: true,
                  strokeWidth: 2
                }),
              $(go.Shape, // the arrowhead
                {
                  toArrow: "Standard",
                  stroke: null
                })
            ),
          model: new go.GraphLinksModel([ // specify the contents of the Palette
            {
              text: "Start",
              figure: "Ellipse",
              "size": "50 50",
              fill: "#00AD5F"
            },
            {
              text: "Step",
              figure: "Rectangle",
              "size": "50 50"
            },
            {
              text: "Circle",
              figure: "Circle",
              "size": "50 50"
            },
            {
              text: "Triangle",
              figure: "Triangle",
              "size": "50 50"
            },
            {
              text: "Cloud",
              figure: "Cloud",
              "size": "50 50"
            },
            {
              text: "Male",
              figure: "GenderMale",
              "size": "50 50"
            },
            {
              text: "Female",
              figure: "GenderFemale",
              "size": "50 50"
            },
            {
              text: "DB",
              figure: "Database",
              fill: "lightgray",
              "size": "50 50"
            },
            {
              text: "Condition",
              figure: "Diamond",
              fill: "lightskyblue",
              "size": "50 50"
            },
            {
              text: "End",
              figure: "Ellipse",
              "size": "50 50",
              fill: "#CE0620"
            },
            {
              text: "Comment",
              figure: "RoundedRectangle",
              fill: "lightyellow",
              "size": "50 50"
            },
            {
              text: "Asterisk",
              figure: "AsteriskLine",
              "size": "50 50"
            },
            {
              text: "Line",
              figure: "LineH",
              "size": "50 50"
            },
            {
              text: "XLine",
              figure: "XLine",
              "size": "50 50"
            },
            {
              text: "Curve",
              figure: "Curve4",
              "size": "50 50"
            },
            {
              text: "Curve",
              figure: "Curve1",
              "size": "50 50"
            },
            {
              text: "Curve",
              figure: "Curve2",
              "size": "50 50"
            },
            {
              text: "Curve",
              figure: "Curve3",
              "size": "50 50"
            },
            {
              text: "Pie",
              figure: "Pie",
              "size": "50 50 "
            },
            {
              text: "PiePiece",
              figure: "PiePiece",
              "size": "50 50"
            },
            {
              text: "Not Allowed",
              figure: "NotAllowed",
              "size": "50 50",
              fill: "#CE0620"
            },
            {
              text: "Tree",
              figure: "Club",
              "size": "50 50"
            },
            {
              text: "Pyramid",
              figure: "Pyramid2",
              "size": "50 50"
            },
            {
              text: "Multi Process",
              figure: "MultiProcess",
              "size": "50 50"
            },
            {
              text: "Actor",
              figure: "Actor",
              "size": "50 50"
            },
            {
              text: "Arrow",
              figure: "Arrow",
              "size": "50 50"
            },
            {
              text: "Junction",
              figure: "Junction",
              "size": "50 50",
              fill: "#CE0620"
            },
            {
              text: "Interrupt",
              figure: "Interrupt",
              "size": "50 50"
            },
            {
              text: "Inductor",
              figure: "Inductor",
              "size": "50 50"
            },
            {
              text: "Resistor",
              figure: "Resistor",
              "size": "50 50"
            },
            {
              text: "Power",
              figure: "Power",
              "size": "50 50"
            },
            {
              text: "Wifi",
              figure: "Wifi",
              "size": "50 50"
            },
            {
              text: "Ethernet",
              figure: "Ethernet",
              "size": "50 50"
            },
            {
              text: "Bluetooth",
              figure: "Bluetooth",
              "size": "50 50"
            },
            {
              text: "NinePointedBurst",
              figure: "NinePointedBurst",
              "size": "50 50"
            },
            {
              text: "Lightning",
              figure: "Lightning",
              "size": "50 50"
            },
            {
              text: "HourGlass",
              figure: "HourGlass",
              "size": "50 50"
            },
            {
              text: "Cone",
              figure: "Cone2",
              "size": "50 50"
            },
            {
              text: "Cylinder",
              figure: "Cylinder1",
              "size": "50 50"
            },
            {
              text: "Cylinder",
              figure: "Cylinder2",
              "size": "50 50"
            },
            {
              text: "Cylinder",
              figure: "Cylinder3",
              "size": "50 50"
            },
            {
              text: "Cylinder",
              figure: "Cylinder4",
              "size": "50 50"
            },
            {
              text: "Collate",
              figure: "Collate",
              "size": "50 50"
            },
            {
              text: "DoubleEndArrow",
              figure: "DoubleEndArrow",
              "size": "50 50"
            },
            {
              text: "DoubleArrow",
              figure: "DoubleArrow",
              "size": "50 50"
            },
            {
              text: "IBeamArrow",
              figure: "IBeamArrow",
              "size": "50 50"
            },
            {
              text: "Cube",
              figure: "Cube1",
              "size": "50 50"
            },
            {
              text: "Sort",
              figure: "Sort",
              "size": "50 50"
            },
            {
              text: "FireHazard",
              figure: "FireHazard",
              "size": "50 50"
            },
            {
              text: "E-Mail",
              figure: "BpmnTaskMessage",
              "size": "50 50"
            },
            {
              text: "List",
              figure: "BpmnEventConditional",
              "size": "50 50"
            },
            {
              text: "Timer",
              figure: "BpmnEventTimer",
              "size": "50 50"
            },
            {
              text: "Caution",
              figure: "Caution",
              "size": "50 50"
            },
            {
              text: "FallOut",
              figure: "FallOut",
              "size": "50 50"
            },
            {
              text: "Package",
              figure: "Package",
              "size": "50 50"
            },
            {
              text: "Component",
              figure: "Component",
              "size": "50 50"
            },
            {
              text: "Boat Shipment",
              figure: "Boat Shipment",
              "size": "50 50"
            },
            {
              text: "TruckShipment",
              figure: "TruckShipment",
              "size": "50 50"
            },
            {
              text: "RailShipment",
              figure: "RailShipment",
              "size": "50 50"
            },
            {
              text: "ForkLift",
              figure: "ForkLift",
              "size": "50 50"
            },
            {
              text: "Customer/Supplier",
              figure: "Customer/Supplier",
              "size": "50 50"
            },
            {
              text: "Workcell",
              figure: "Workcell",
              "size": "50 50"
            },
            {
              text: "Globe",
              figure: "Globe",
              "size": "50 50"
            },
            {
              text: "WareHouse",
              figure: "WareHouse",
              "size": "50 50"
            },
            {
              text: "Wave",
              figure: "Wave",
              "size": "50 50"
            },
            {
              text: "Help",
              figure: "Help",
              "size": "50 50"
            },
            {
              text: "Fan",
              figure: "TripleFanBlades",
              "size": "50 50"
            },
            {
              text: "Delete",
              figure: "Delete",
              "size": "50 50"
            },
            {
              text: "Battery",
              figure: "Battery",
              "size": "50 50"
            },
            {
              text: "Flag",
              figure: "Flag",
              "size": "50 50"
            },
            {
              text: "Location",
              figure: "Location",
              "size": "50 50"
            },
            {
              text: "Lock",
              figure: "Lock",
              "size": "50 50"
            },
            {
              text: "Unlocked",
              figure: "Unlocked",
              "size": "50 50"
            },
            {
              text: "Gear",
              figure: "Gear",
              "size": "50 50"
            },
            {
              text: "4Arrows",
              figure: "4Arrows",
              "size": "50 50"
            },
            {
              text: "Recycle",
              figure: "Recycle",
              "size": "50 50"
            },
            {
              text: "Building",
              figure: "Building",
              "size": "50 50"
            },
            {
              text: "Staircase",
              figure: "Staircase",
              "size": "50 50"
            },
            {
              text: "Plane",
              figure: "Plane",
              "size": "50 50"
            },
            {
              text: "Key",
              figure: "Key",
              "size": "50 50"
            },
            {
              text: "Repeat",
              figure: "Repeat",
              "size": "50 50"
            },
            {
              text: "Terminal",
              figure: "Terminal",
              "size": "50 50"
            },
            {
              text: "Drink",
              figure: "Drink",
              "size": "50 50"
            },
            {
              text: "Beaker",
              figure: "Beaker",
              "size": "50 50"
            },
            {
              text: "Download",
              figure: "Download",
              "size": "50 50"
            },
          ], [
            // the Palette also has a disconnected Link, which the user can drag-and-drop
            {
              points: new go.List( /*go.Point*/ ).addAll([new go.Point(0, 0), new go.Point(20, 0), new go.Point(20, 30), new go.Point(20, 30)])
            },
          ])
        });
  }

  // Show the diagram's model in JSON format that the user may edit
  function save() {
    saveDiagramProperties(); // do this first, before writing to JSON
    document.getElementById("mySavedModel").value = myDiagram.model.toJson();
    myDiagram.isModified = false;
    document.getElementById("dfdForm").submit();
  }

  function load() {
    myDiagram.model = go.Model.fromJson(document.getElementById("mySavedModel").value);
    loadDiagramProperties(); // do this after the Model.modelData has been brought into memory
  }

  function deleteData() {
    if (myDiagram.commandHandler.canDeleteSelection()) {
      myDiagram.commandHandler.deleteSelection();
      var deleteButton = document.getElementById("deleteButton");
      deleteButton.disabled = true;
    } else {
      deleteButton.disabled = true;
    }
  }

  function saveDiagramProperties() {
    myDiagram.model.modelData.position = go.Point.stringify(myDiagram.position);
  }

  function loadDiagramProperties(e) {
    // set Diagram.initialPosition, not Diagram.position, to handle initialization side-effects
    var pos = myDiagram.model.modelData.position;
    if (pos) myDiagram.initialPosition = go.Point.parse(pos);
  }
  window.addEventListener('DOMContentLoaded', init);
</script>
