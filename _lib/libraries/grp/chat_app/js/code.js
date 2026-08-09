var baseUrl = "http://localhost:3300";
var io = io(baseUrl);

var sender = "";

var userReceiver = {};
var usersList = {};

function startSession(name) {
  sender = name;

  io.emit("user_connected", name);

  getLastChats();
  getUsersList();
}

function onUserSelected(username) {
  //receiver = username;

  userReceiver = usersList.find(user => user.name === username);
  userReceiver.conver_id = createConverId(userReceiver.name, sender);
  console.log(userReceiver);
  
  $("#chatPanel").removeClass('hide');
  $("#chatPanelAlt").addClass('hide');

  userReceiverInfo(userReceiver);

  newMessageHide();

  $.ajax({
    url: baseUrl+"/get_messages",
    method: "post",
    data: {
      conver_id: userReceiver.conver_id
      /*sender,
      receiver*/
    },
    success: function (response) {

      var messages = JSON.parse(response);
      var html = "";

      document.getElementById("conversation").innerHTML = "";

      messages.forEach(function (data) {

        var dir = data.sender === sender ? "sender" : "receiver";

        html += 
          '<div class="row message-body">'+
            '<div class="col-sm-12 message-main-'+dir+'">'+
              '<div class="'+dir+'">'+
                '<div class="message-text">'+data.message+'</div>'+
                '<span class="message-time pull-right">'+formatTime(data.created_at)+'</span>'+
              '</div>'+
            '</div>'+
          '</div>';
      });

      document.getElementById("conversation").innerHTML += html;
      $('#conversation').scrollTop($('#conversation').prop("scrollHeight"));
    },
  });
}

function sendMessage(message) {
  var created_at = moment().format('YYYY-MM-DD HH:mm:ss');
  //var conversation_id = createConverId(receiver, sender);
  
  io.emit("send_message", {
    sender: sender,
    receiver: userReceiver.name,
    message: message,
    conversation_id: userReceiver.conver_id,
    created_at: created_at
  });

  console.log({sender, userReceiver, message, created_at});

  //append your own message
  var html = "";
  html += '<div class="row message-body">'+
            '<div class="col-sm-12 message-main-sender">'+
              '<div class="sender">'+
                '<div class="message-text">'+message+'</div>'+
                '<span class="message-time pull-right">'+formatTime(created_at)+'</span>'+
              '</div>'+
            '</div>'+
          '</div>';

  document.getElementById("conversation").innerHTML += html;
  $('#conversation').scrollTop($('#conversation').prop("scrollHeight"));

  return false;
}

function getLastChats () {
  $.ajax({
    url: baseUrl+"/get_last_chats",
    method: "post",
    data: {
      user: sender
    },
    success: function (response) {      
      var data = JSON.parse(response);
      generateLastChatsList(data, "lastChats");       
    }
  });
}

function getUsersList () {
  $.ajax({
    url: baseUrl+"/get_users",
    method: "post",
    success: function (response) {
      var data = JSON.parse(response);
      console.log(data);
      usersList = data.filter(user => user.name !== sender);

      console.log(usersList);

      generateUsersList(usersList, "users");
    },
  });
}

function generateLastChatsList (data, id) {
  var html = "";

  data.forEach(function (item) {

    html += 
      '<div class="row sideBar-body" onClick="onUserSelected(\''+item.sender+'\');">'+
          '<div class="col-sm-3 col-xs-3 sideBar-avatar">'+
            '<div class="avatar-icon">'+
              '<img src="images/user.png">'+
            '</div>'+
          '</div>'+
          '<div class="col-sm-9 col-xs-9 sideBar-main">'+
            '<div class="row">'+
              '<div class="col-sm-8 col-xs-8 sideBar-name">'+
                '<span class="name-meta text-bold">' + item.sender + '</span><br>'+
                '<span class="name-meta">' + strLimit(item.message) + '</span>'+
              '</div>'+
              '<div class="col-sm-4 col-xs-4 pull-right sideBar-time">'+
                '<span class="time-meta pull-right">' + formatTime(item.created_at) + '</span>'+
              '</div>'+
            '</div>'+
          '</div>'+
        '</div>';
  });

  document.getElementById(id).innerHTML += html;
}

function generateUsersList (data, id) {
  var html = "";

  data.forEach(function (item) {

    html += 
      '<div class="row sideBar-body" onClick="onUserSelected(\''+item.name+'\');">'+
          '<div class="col-sm-3 col-xs-3 sideBar-avatar">'+
            '<div class="avatar-icon">'+
              '<img src="images/user.png">'+
            '</div>'+
          '</div>'+
          '<div class="col-sm-9 col-xs-9 sideBar-main">'+
            '<div class="row">'+
              '<div class="col-sm-8 col-xs-8 sideBar-name">'+
                '<span class="name-meta text-bold">' + item.name + '</span>'+
              '</div>'+
              '<div class="col-sm-4 col-xs-4 pull-right sideBar-time">'+
                '<span class="time-meta pull-right"></span>'+
              '</div>'+
            '</div>'+
          '</div>'+
        '</div>';
  });

  document.getElementById(id).innerHTML += html;
}

function userReceiverInfo(user) {
  document.getElementById("nickName").innerHTML = user.name;
  
  if (user.active) {
    $("#status").removeClass('hide');  
  } else {
    $("#status").addClass('hide');
  }
}

$("#comment").keypress(function(e) {
  if(e.which == 13) {
    var message = sanitize($.trim($(this).val()));
    if (message != ""){
      sendMessage(message);
      $(this).val("");
    }

  }
});

io.on("new_message", function (data) {
  var html = "";

  console.log(data);

  html += '<div class="row message-body">'+
            '<div class="col-sm-12 message-main-receiver">'+
              '<div class="receiver">'+
                '<div class="message-text">'+data.message+'</div>'+
                '<span class="message-time pull-right">'+formatTime(data.created_at)+'</span>'+
              '</div>'+
            '</div>'+
          '</div>';

  document.getElementById("conversation").innerHTML += html;
  $('#conversation').scrollTop($('#conversation').prop("scrollHeight"));
});

io.on("user_connected", function (username) {

  updateUsersListStatus(username, true);
  updateUserReceiverStatus(username, true);

  if (userReceiver.name === username) {
    userReceiverInfo(userReceiver);
  }

  console.log('user_list', usersList);
  console.log('receiver', userReceiver);
  console.log(username, 'is ONLINE');
});

io.on("user_disconnected", function (username) {
  updateUsersListStatus(username, false);
  updateUserReceiverStatus(username, false);

  if (userReceiver.name === username) {
    userReceiverInfo(userReceiver);
  }
  
  console.log('user_list', usersList);
  console.log('receiver', userReceiver);
  console.log(username, 'is OFFLINE');
});

$("#searchText").on("change paste keyup", function() {
  var value = $(this).val().toLowerCase();

  $("#lastChats .row.sideBar-body").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
  });
});

$("#composeText").on("change paste keyup", function() {
  var value = $(this).val().toLowerCase();

  $("#users .row.sideBar-body").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
  });
});

function updateUsersListStatus(name, value) {
  var user = usersList.find(function(u) {
    return u.name === name;
  });
  
  if (user) {
    user.active = value;
  }
}

function updateUserReceiverStatus(name, value) {
  if (userReceiver.name === name) {
    userReceiver.active = value;
  }
}

function newMessageShow () {
  $("#searchText").val('');
  $(".side-two").css({
    "left": "0"
  });
}

function newMessageHide () {
  $("#searchText").val('');
  $(".side-two").css({
    "left": "-100%"
  });
}

function strLimit (str) {
  if (str.length > 25) {
    return str.substring(0, 24) + "..."; 
  }

  return str;
}

function formatTime (datetime) {
  return moment(datetime).format('hh:mm a');
}

function sanitize (input) {
  return input.replace(/<(|\/|[^>\/bi]|\/[^>bi]|[^\/>][^>]+|\/[^>][^>]+)>/g, '');
}

function createConverId (rec, sen) {
  return [rec, sen].sort().join('_');
}
