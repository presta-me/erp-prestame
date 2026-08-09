var themes = [
  [  ["#252245", "#3d3876", "#4a1da0", "#4c53a1", "#6d79d0", "#84a5a3", "#a9cfac"] , "white", "white", "white","#d0d0d0","#d0d0d0", "darkred"],
  ["#E6F7FF", "white", "black", "black","#d0d0d0","#d0d0d0", "darkred"],
  ["#FFFFFF", "#EAEDF2", "#94C8FF", "black","#d0d0d0","#d0d0d0", "darkred"],
];

var strDivId, strAppEdit, strAppSave, arrLangs;
function drawChart(theme, divId, appEdit, appSave, langs) {    
  strDivId = divId;
  strAppEdit = appEdit;
  strAppSave = appSave;
  arrLangs = langs;

  var nodecolor =  themes[ theme-1 ][0];
  var bgcolor =  themes[ theme-1 ][1];
  var namecolor =  themes[ theme-1 ][2];
  var txtcolor =  themes[ theme-1 ][3];
  var bordercolor =  themes[ theme-1 ][4];
  var linkcolor =  themes[ theme-1 ][5];
  var hovercolor =  themes[ theme-1 ][6];
      
    var $ = go.GraphObject.make;  // for conciseness in defining templates
    myDiagram =
      $(go.Diagram, strDivId, // must be the ID or reference to div
        {
          initialContentAlignment: go.Spot.Center,
          maxSelectionCount: 1, // users can select only one part at a time
          validCycle: go.Diagram.CycleDestinationTree, // make sure users can only create trees
          "clickCreatingTool.archetypeNodeData": {}, // allow double-click in background to create a new node
          "clickCreatingTool.insertPart": function() {  // customize the data for the new node
            insertNode(0);
          },
          layout:
            $(go.TreeLayout,
              {
                treeStyle: go.TreeLayout.StyleLastParents,
                arrangement: go.TreeLayout.ArrangementHorizontal,
                // properties for most of the tree:
                angle: 90,
                layerSpacing: 35,
                // properties for the "last parents":
                alternateAngle: 90,
                alternateLayerSpacing: 35,
                alternateAlignment: go.TreeLayout.AlignmentBus,
                alternateNodeSpacing: 20
              }),
          "undoManager.isEnabled": true // enable undo & redo
        });

    // manage boss info manually when a node or link is deleted from the diagram
    myDiagram.addDiagramListener("SelectionDeleting", function(e) {
      var part = e.subject.first(); // e.subject is the myDiagram.selection collection,
                                    // so we'll get the first since we know we only have one selection
      myDiagram.startTransaction("clear boss");
      if (part instanceof go.Node) {
        var it = part.findTreeChildrenNodes(); // find all child nodes
        while(it.next()) { // now iterate through them and clear out the boss information
          var child = it.value;
          var bossText = child.findObject("boss"); // since the boss TextBlock is named, we can access it by name
          if (bossText === null) return;
          bossText.text = "";
        }
      } else if (part instanceof go.Link) {
        var child = part.toNode;
        var bossText = child.findObject("boss"); // since the boss TextBlock is named, we can access it by name
        if (bossText === null) return;
        bossText.text = "";
      }
      myDiagram.commitTransaction("clear boss");
    });
    
    //The initial Colors    
    
    var levelColors = nodecolor;
    // override TreeLayout.commitNodes to also modify the background brush based on the tree depth level
    myDiagram.layout.commitNodes = function() {
      go.TreeLayout.prototype.commitNodes.call(myDiagram.layout);  // do the standard behavior
      // then go through all of the vertexes and set their corresponding node's Shape.fill
      // to a brush dependent on the TreeVertex.level value
      if (theme == 1){
         myDiagram.layout.network.vertexes.each(function(v) {
            if (v.node) {
              var level = v.level % (levelColors.length);
              var color = levelColors[level];
              var shape = v.node.findObject("SHAPE");
              if (shape) shape.fill = $(go.Brush, "Linear", { 0: color, 1: go.Brush.lightenBy(color, 0.05), start: go.Spot.Left, end: go.Spot.Right });
            }
          })          
      }else{          
        myDiagram.nodes.each(function(n) {
            var shape = n.findObject("SHAPE");
            var GO = go.GraphObject.make;            
            if (shape) shape.fill = GO(go.Brush, "Linear", { 0 : nodecolor, 1 : go.Brush.lightenBy(nodecolor, 0.05), start : go.Spot.Left, end : go.Spot.Right });
        })
      }
    };
    
    // this is used to determine feedback during drags
    function mayWorkFor(node1, node2) {
      if (!(node1 instanceof go.Node)) return false;  // must be a Node
      if (node1 === node2) return false;  // cannot work for yourself
      if (node2.isInTreeOf(node1)) return false;  // cannot work for someone who works for you
      return true;
    }
    // This function provides a common style for most of the TextBlocks.
    // Some of these values may be overridden in a particular TextBlock.
    function textStyle(color) {
      return { font: "9pt  Segoe UI,sans-serif", stroke: color };
    }
    // This converter is used by the Picture.
    function findHeadShot(photo) {    	
		return photo;
    }
    
    // define the Node template
    myDiagram.nodeTemplate =
      $(go.Node, "Auto",
        { doubleClick: function (e, node) {
            var empkey = node.part.data.key;
            tb_show('', '../'+ strAppEdit +'/?empkey='+empkey+'&amp;KeepThis=true&amp;TB_iframe=true&amp;height=600&amp;width=600', null);
            }
        },
        { // handle dragging a Node onto a Node to (maybe) change the reporting relationship
          mouseDragEnter: function (e, node, prev) {
            var diagram = node.diagram;
            var selnode = diagram.selection.first();
            if (!mayWorkFor(selnode, node)) return;
            var shape = node.findObject("SHAPE");
            if (shape) {
              shape._prevFill = shape.fill;  // remember the original brush
              shape.fill = hovercolor;
            }
          },
          mouseDragLeave: function (e, node, next) {
            var shape = node.findObject("SHAPE");
            if (shape && shape._prevFill) {
              shape.fill = shape._prevFill;  // restore the original brush
            }
          },
          mouseDrop: function (e, node) {
            var diagram = node.diagram;
            var selnode = diagram.selection.first();  // assume just one Node in selection
            if (mayWorkFor(selnode, node)) {
              // find any existing link into the selected node
              var link = selnode.findTreeParentLink();
              if (link !== null) {  // reconnect any existing link
                link.fromNode = node;
              } else {  // else create a new link
                diagram.toolManager.linkingTool.insertLink(node, node.port, selnode, selnode.port);
              }
            }
            save();
          }
        },
        // for sorting, have the Node.text be the data.name
        new go.Binding("text", "name"),
        // bind the Part.layerName to control the Node's layer depending on whether it isSelected
        new go.Binding("layerName", "isSelected", function(sel) { return sel ? "Foreground" : ""; }).ofObject(),
        // define the node's outer shape
        $(go.Shape, "RoundedRectangle",
          {
            name: "SHAPE", fill: "white", stroke: bordercolor,
            // set the port properties:
            portId: "", fromLinkable: true, toLinkable: true, cursor: "pointer"
          }),
        $(go.Panel, "Horizontal",
          $(go.Picture,
            {
              name: "Picture",
              desiredSize: new go.Size(55, 60),
              margin: new go.Margin(5, 10, 5, 5)
            },
            new go.Binding("source", "photo", findHeadShot)),
          // define the panel where the text will appear
          $(go.Panel, "Table",
            {
              maxSize: new go.Size(150, 999),
              margin: new go.Margin(5, 10, 0, 3),
              defaultAlignment: go.Spot.Left
            },
            $(go.RowColumnDefinition, { column: 2, width: 4 }),
            $(go.TextBlock, textStyle(namecolor),  // the name
              {
                name: "NAME", row: 0, column: 0, columnSpan: 5,
                font: "12pt Segoe UI,sans-serif",
                editable: true, isMultiline: false,
                minSize: new go.Size(10, 16),
                margin: new go.Margin(0, 0, 10, 0),
                textEdited: function(textBlock, previousText, currentText) { save(); }
              },
              new go.Binding("text", "name").makeTwoWay()),
            $(go.TextBlock, arrLangs[0] + ": ", textStyle(txtcolor),
              { name: "TITLELBL", row: 1, column: 0 }),
            $(go.TextBlock, textStyle(txtcolor),
              {
                name: "TITLE", row: 1, column: 1, columnSpan: 4,
                editable: true, isMultiline: false,
                minSize: new go.Size(10, 14),
                margin: new go.Margin(0, 0, 0, 3),
                textEdited: function(textBlock, previousText, currentText) { save(); }
              },
              new go.Binding("text", "title").makeTwoWay()),
            $(go.TextBlock, textStyle(txtcolor),
              { name: "KEY", row: 2, column: 0 },
              new go.Binding("text", "key", function(v) {return arrLangs[1] + ": " + v;})),
            $(go.TextBlock, textStyle(txtcolor),
              { name: "BOSS", row: 2, column: 3, }, // we include a name so we can access this TextBlock when deleting Nodes/Links
              new go.Binding("text", "parent", function(v) { return arrLangs[2] + ": " + v;}))            
          )  // end Table Panel
        ) // end Horizontal Panel
      );  // end Node
      
    // the context menu is opned with the mouse right click
    
    myDiagram.nodeTemplate.contextMenu =
      $(go.Adornment, "Vertical",
        $("ContextMenuButton",         
          $(go.TextBlock, arrLangs[3]),
          {
            click: function(e, obj) {
			  var empkey = obj.part.data.key;
			  insertNode(empkey);
              }
          }
        ),
        $("ContextMenuButton",
          $(go.TextBlock, arrLangs[4]),
          {
            click: function(e, obj) {
              // reparent the subtree to this node's boss, then remove the node
              var node = obj.part.adornedPart;
              if (node !== null) {
                myDiagram.startTransaction("reparent remove");
                var chl = node.findTreeChildrenNodes();
                // iterate through the children and set their parent key to our selected node's parent key
                while(chl.next()) {
                  var emp = chl.value;
                  myDiagram.model.setParentKeyForNodeData(emp.data, node.findTreeParentNode().data.key);
                }
                // and now remove the selected node itself
                var empkey = node.part.data.key;
                deleteNode(empkey);
                myDiagram.model.removeNodeData(node.data);
                myDiagram.commitTransaction("reparent remove");
                save();
              }
            }
          }
        ),
        $("ContextMenuButton",
          $(go.TextBlock, arrLangs[5]),
          {
            click: function(e, obj) {
              // remove the whole subtree, including the node itself
              var node = obj.part.adornedPart;
              if (node !== null) {
                //remove children
                var chl = node.findTreeChildrenNodes();
                while(chl.next()) {
                  var childkey = chl.value.data.key;
                  deleteNode(childkey);
                }
                //end of remove children
                var empkey = node.part.data.key;
                deleteNode(empkey); // delete the main node
                
                myDiagram.startTransaction("remove dept");
                myDiagram.removeParts(node.findTreeParts());
                myDiagram.commitTransaction("remove dept");
                save();
              }
            }
          }
        )
      );      
      
    // define the Link template
    myDiagram.linkTemplate =
      $(go.Link, go.Link.Orthogonal,
        { corner: 5, relinkableFrom: true, relinkableTo: true },
        $(go.Shape, { strokeWidth: 4, stroke: linkcolor }));  // the link shape
    
    load(bgcolor);
        
  }


function load(bgcolor) {
myDiagram.model = go.Model.fromJson(document.getElementById("arraynodes_old").value);
document.getElementById( strDivId ).style.backgroundColor = bgcolor;
}

function insertNode(empboss = 0) {
  $.post( "../"+ strAppSave +"/index.php",
		{ ajaxtp: "insert", empboss: empboss })
		.done(function(response,status){			
			//myDiagram.startTransaction("add example_gojs"); 
			var newemp = { key: response, name: arrLangs[7], title: arrLangs[8], photo: "../_lib/img/grp__NM__img__NM__me.png", parent: empboss };
			myDiagram.model.addNodeData(newemp);
			//myDiagram.commitTransaction("add example_gojs");
		});
}
function deleteNode(empkey) {      
  $.post( "../"+ strAppSave +"/index.php",
		{ ajaxtp: "delete", empkey: empkey },
		function(response,status){                 
			return response;
		}
	);
}
	
function save() {
document.getElementById("arraynodes_new").value = myDiagram.model.toJson();

var val1 = $("#arraynodes_old").val();
var val2 = $("#arraynodes_new").val();

	$.post( "../"+ strAppSave +"/index.php",
			{ ajaxtp: "save", arraynodes_old: val1, arraynodes_new: val2 },
			function(response,status){ 
				return response;
			}
	);
document.getElementById("arraynodes_old").value = myDiagram.model.toJson();    
}

// A custom command, for changing the color of the selected node(s).
function reloadChart(theme) {
	var str = $("#selected_theme").html();
	var txt = str.split(" ", 1);
    $("#selected_theme").html(txt+" "+theme);
	myDiagram.div = null;
    drawChart(theme, strDivId, strAppEdit, strAppSave, arrLangs);
}


function drawThemeButtons()
{
    for(it=1; it <= themes.length; it++)
    {
		arr_pos = it - 1;
		bg_color = themes[arr_pos][0];
		if( Array.isArray(bg_color) ) bg_color = themes[arr_pos][0][0];
		$("#divthemes").append('<button id="theme'+ it +'" onclick="reloadChart('+ it +')" class="themebtn" style="background-color: '+bg_color+'; color: '+themes[arr_pos][2]+';">'+ arrLangs[6] +' '+ it +'</button>');
	}
}