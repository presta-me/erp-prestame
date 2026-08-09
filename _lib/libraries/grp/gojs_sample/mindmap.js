var strDivId, strJsonFld, strColorFld, strFontColorFld, strBgColorFld, strSizeFld, strWeightFld, strFamilyFld, arrLangs;
function drawChart(divId, jsonfld, colorfld, fontcolorfld, bgcolorfld, sizefld, weightfld, familyfld, langs) {
    var $ = go.GraphObject.make;
	
	strDivId = divId;
	strJsonFld = jsonfld;
	strColorFld = colorfld;
	strFontColorFld = fontcolorfld;
	strBgColorFld = bgcolorfld;
	strSizeFld = sizefld;
	strWeightFld = weightfld;
	strFamilyFld = familyfld;
	arrLangs = langs;
	

    myDiagram =
      $(go.Diagram, strDivId,
        {
          // when the user drags a node, also move/copy/delete the whole subtree starting with that node
          "commandHandler.copiesTree": true,
          //"commandHandler.deletesTree": true,
          "draggingTool.dragsTree": true,
          initialContentAlignment: go.Spot.Center,  // center the whole graph
          "undoManager.isEnabled": true
        });

    // when the document is modified, add a "*" to the title and enable the "Save" button
    myDiagram.addDiagramListener("Modified", function(e) {
      //var button = document.getElementById("SaveButton");
      //if (button) button.disabled = !myDiagram.isModified;
      var idx = document.title.indexOf("*");
      if (myDiagram.isModified) {
        if (idx < 0) document.title += "*";
      } else {
        if (idx >= 0) document.title = document.title.substr(0, idx);
      }
    });
	
	// delete node and subtree and save it
    myDiagram.addDiagramListener("SelectionDeleting", function(e, obj) {
	  // remove the whole subtree, including the node itself
		var part = myDiagram.selection.first();	
		var rootX = myDiagram.findNodeForKey(0);
		//myDiagram.startTransaction("remove nodes");
		if(part !== rootX ) {			
			myDiagram.removeParts(part.findTreeParts());
			layoutTree(rootX);		
		save(); 
		}else{
			//myDiagram.currentTool.doCancel();
			load();
		}
		//myDiagram.commitTransaction("remove nodes");
	});

    // a node consists of some text with a line shape underneath
    myDiagram.nodeTemplate =
      $(go.Node, "Auto",
		$(go.Shape, "RoundedRectangle",
          {
            name: "LINK",
			stretch: go.GraphObject.Horizontal,
            strokeWidth: 3,
            // this line shape is the port -- what links connect with
            portId: "", fromSpot: go.Spot.LeftRightSides, toSpot: go.Spot.LeftRightSides
          },
			new go.Binding("stroke", "brush"),
			new go.Binding("fill", "background")
		  ),
        $(go.TextBlock,
          {
            name: "TEXT",
            minSize: new go.Size(30, 15),
			//font: strWeightFld +" "+ strSizeFld +"pt "+ strFamilyFld,
			stretch: go.GraphObject.Fill,
            editable: true,
			textEdited: function(textBlock, previousText, currentText) { save(); }
          },
          // remember not only the text string but the scale and the font in the node data
          new go.Binding("text", "text").makeTwoWay(),
          new go.Binding("scale", "scale").makeTwoWay(),
		  new go.Binding("stroke", "stroke").makeTwoWay(),
          new go.Binding("font", "font").makeTwoWay()
		  ),        
        // remember the locations of each node in the node data
        new go.Binding("location", "loc", go.Point.parse).makeTwoWay(go.Point.stringify),
        // make sure text "grows" in the desired direction
        new go.Binding("locationSpot", "dir", function(d) { return spotConverter(d, false); })
      );

    // selected nodes show a button for adding children
    myDiagram.nodeTemplate.selectionAdornmentTemplate =
      $(go.Adornment, "Spot",
        $(go.Panel, "Auto",
          // this Adornment has a rectangular blue Shape around the selected node
          $(go.Shape, { fill: null, stroke: "dodgerblue", strokeWidth: 3 }),
          $(go.Placeholder, { margin: new go.Margin(4, 4, 0, 4) })
        ),
        // and this Adornment has a Button to the right of the selected node
        $("Button",
          {
            alignment: go.Spot.Right,
            alignmentFocus: go.Spot.Left,
            click: addNodeAndLink  // define click behavior for this Button in the Adornment
          },
          $(go.TextBlock, "+",  // the Button content
            {  click: function(e, obj) { updateNode(obj); }
			})
        )
      );

    // the context menu with options for each node
    myDiagram.nodeTemplate.contextMenu =
      $(go.Adornment, "Vertical",       
        $("ContextMenuButton",
          $(go.TextBlock, arrLangs[0]),
          { click: function(e, obj) { updateNode(obj); save(); } })
      );

    // a link is just a Bezier-curved line of the same color as the node to which it is connected
    myDiagram.linkTemplate =
      $(go.Link,
        {
          curve: go.Link.Bezier,
          fromShortLength: -2,
          toShortLength: -2,
          selectable: false
        },
        $(go.Shape,
          { name: "LINKFROM", strokeWidth: 3 },
          new go.Binding("stroke", "toNode", function(n) {
            if (n.data.brush) return n.data.brush;
            return "black";
          }).ofObject())
      );

    // the Diagram's context menu just displays commands for general functionality
    myDiagram.contextMenu =
      $(go.Adornment, "Vertical",
        $("ContextMenuButton",
          $(go.TextBlock, arrLangs[2]),
          { click: function(e, obj) { e.diagram.commandHandler.undo(); save(); } },
          new go.Binding("visible", "", function(o) { return o.diagram && o.diagram.commandHandler.canUndo(); }).ofObject()),
        $("ContextMenuButton",
          $(go.TextBlock, arrLangs[3]),
          { click: function(e, obj) { e.diagram.commandHandler.redo(); save(); } },
          new go.Binding("visible", "", function(o) { return o.diagram && o.diagram.commandHandler.canRedo(); }).ofObject()),
      );

    myDiagram.addDiagramListener("SelectionMoved", function(e) {
      var rootX = myDiagram.findNodeForKey(0).location.x;
      myDiagram.selection.each(function(node) {
          if (node.data.parent !== 0) return; // Only consider nodes connected to the root
          var nodeX = node.location.x;
          if (rootX < nodeX && node.data.dir !== "right") {
            updateNodeDirection(node, "right");
          } else if (rootX > nodeX && node.data.dir !== "left") {
            updateNodeDirection(node, "left");
          }
          layoutTree(node);
        });
    });

    // read in the predefined graph using the JSON format data held in the "mySavedModel" textarea
    load();
  }

  function spotConverter(dir, from) {
    if (dir === "left") {
      return (from ? go.Spot.Left : go.Spot.Right);
    } else {
      return (from ? go.Spot.Right : go.Spot.Left);
    }
	save();
  }

  function updNode(node) {
	var txt_node = node.findObject("TEXT");
    var line_color_node = node.findObject("LINK");
	var txt_size = document.getElementById(strSizeFld).value ;
	var txt_family = document.getElementById(strFamilyFld).value ;
	var fontColor = document.getElementById(strFontColorFld).value ;
	var bgColor = document.getElementById(strBgColorFld).value ;
	var fontWeight = document.getElementById(strWeightFld).value ;
	var linkColor = document.getElementById(strColorFld).value ;
	
	if( linkColor !== "" ){ line_color_node.stroke = linkColor; node.data.brush = linkColor; }
	if( bgColor !== "" ){ line_color_node.fill = bgColor; node.data.background = bgColor; } 
	if( fontColor !== "" ){ txt_node.stroke = fontColor; }
	txt_node.font = fontWeight+" "+txt_size +" "+ txt_family;
	
	var rootX = myDiagram.findNodeForKey(0);
	layoutTree(rootX);
	
	save();
  }
  
  function updateNode(obj) {	  
    var adorn = obj.part;	
    var node = adorn.adornedPart;	
	updNode(node);	
  }


  function updateNodeDirection(node, dir) {
    myDiagram.model.setDataProperty(node.data, "dir", dir);
    // recursively update the direction of the child nodes
    var chl = node.findTreeChildrenNodes(); // gives us an iterator of the child nodes related to this particular node
    while(chl.next()) {
      updateNodeDirection(chl.value, dir);
    }
	save();
  }


  function addNodeAndLink(e, obj) {
    var adorn = obj.part;
    var diagram = adorn.diagram;
    diagram.startTransaction("Add Node");
    var oldnode = adorn.adornedPart;
    var olddata = oldnode.data; 
	var rootX = myDiagram.findNodeForKey(0);
	var txt_size = document.getElementById(strSizeFld).value ;
	var txt_family = document.getElementById(strFamilyFld).value ;
	var fontColor = document.getElementById(strFontColorFld).value ;
	var bgColor = document.getElementById(strBgColorFld).value ;
	var fontWeight = document.getElementById(strWeightFld).value ;
	var linkColor = document.getElementById(strColorFld).value ;	
	if( linkColor === "" ){ linkColor = olddata.brush; }
	if( fontColor === "" ){ fontColor = olddata.stroke; }
	if( bgColor === "" ){ bgColor = olddata.background; }
    // copy the brush and direction to the new node data
    var newdata = { text: "idea", font: fontWeight+" "+txt_size +" "+ txt_family, background: bgColor, brush: linkColor, stroke: fontColor, dir: olddata.dir, parent: olddata.key };
    diagram.model.addNodeData(newdata);
    layoutTree(rootX);
    diagram.commitTransaction("Add Node");
	save();
  }

  function layoutTree(node) {
    if (node.data.key === 0) {  // adding to the root?
      layoutAll();  // lay out everything
    } else {  // otherwise lay out only the subtree starting at this parent node
      var parts = node.findTreeParts();
      layoutAngle(parts, node.data.dir === "left" ? 180 : 0);
    }
	save();
  }

  function layoutAngle(parts, angle) {
    var layout = go.GraphObject.make(go.TreeLayout,
        { angle: angle,
          arrangement: go.TreeLayout.ArrangementFixedRoots,
          nodeSpacing: 5,
          layerSpacing: 20,
          setsPortSpot: false, // don't set port spots since we're managing them with our spotConverter function
          setsChildPortSpot: false });
    layout.doLayout(parts);
  }

  function layoutAll() {
    var root = myDiagram.findNodeForKey(0);
    if (root === null) return;
    myDiagram.startTransaction("Layout");
    // split the nodes and links into two collections
    var rightward = new go.Set(go.Part);
    var leftward = new go.Set(go.Part);
    root.findLinksConnected().each(function(link) {
        var child = link.toNode;
        if (child.data.dir === "left") {
          leftward.add(root);  // the root node is in both collections
          leftward.add(link);
          leftward.addAll(child.findTreeParts());
        } else {
          rightward.add(root);  // the root node is in both collections
          rightward.add(link);
          rightward.addAll(child.findTreeParts());
        }
      });
    // do one layout and then the other without moving the shared root node
    layoutAngle(rightward, 0);
    layoutAngle(leftward, 180);
    myDiagram.commitTransaction("Layout");
	save();
  }

  // Show the diagram's model in JSON format
  function save() {
    document.getElementById(strJsonFld).value = myDiagram.model.toJson();
    myDiagram.isModified = false;
  }
  function load() {
    myDiagram.model = go.Model.fromJson(document.getElementById(strJsonFld).value);
  }
  
  function upd_all(){
	  myDiagram.selection.each(function(node) { 
		//var sel_node = node.findObject("TEXT");;
			//alert(sel_node);
			updNode(node);
        });
  }