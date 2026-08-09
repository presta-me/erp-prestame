function openForm() {
  document.getElementById("myForm").style.display = "block";
  document.getElementById("pop").style.display = "none";
}

function closeForm() {
  hideChatBox();
  document.getElementById("myForm").style.display = "none";
  document.getElementById("pop").style.display = "block";
}

function showUsersList() {
  document.getElementById("usersList").style.display = "block";
  document.getElementById("conversationsList").style.display = "none";

  document.getElementById("iconUsers").style.display = "none";
  document.getElementById("iconConversations").style.display = "block";

  document.getElementById("searchUser").style.display = "block";
  document.getElementById("searchConversation").style.display = "none";
}

function hideUsersList() {
  document.getElementById("usersList").style.display = "none";
  document.getElementById("conversationsList").style.display = "block";

  document.getElementById("iconUsers").style.display = "block";
  document.getElementById("iconConversations").style.display = "none";

  document.getElementById("searchUser").style.display = "none";
  document.getElementById("searchConversation").style.display = "block";
}

function showChatBox() {
  document.getElementById("userBox").style.display = "none";
  document.getElementById("chatBox").style.display = "block";
}

function hideChatBox() {
  document.getElementById("userBox").style.display = "block";
  document.getElementById("chatBox").style.display = "none";
  document.getElementById("conversation").innerHTML = "";
  hideUsersList();
  userReceiver = {};
}

function hideTyping() {
  document.getElementById("userTyping").style.display = "none";  
}

function showTyping() {
  document.getElementById("userTyping").style.display = "block";
}

function hideUserStatus() {
  document.getElementById("userStatus").style.display = "none";  
}

function showUserStatus() {
  document.getElementById("userStatus").style.display = "block";
}

function toggleUserStatus(status) {
  if (status) {
    showUserStatus();
  } else {    
    hideUserStatus();
  }
}

function userReceiverInfo(user) {
  document.getElementById("userTitle").innerHTML = user.name;

  toggleUserStatus(user.active);
}

function updateUserReceiverStatus(name, value) {
  if (userReceiver.name === name) {
    userReceiver.active = value;
  }
}

$(function(){
  $("#searchConversation").on("change paste keyup", function() {
    var value = $(this).val().toUpperCase();  

    $("#lastChats .person").filter(function() {
        $(this).toggle($(this).text().toUpperCase().indexOf(value) > -1)
    });
  });

  $("#searchUser").on("change paste keyup", function() {
    var value = $(this).val().toUpperCase();  

    $("#users .person").filter(function() {
        $(this).toggle($(this).text().toUpperCase().indexOf(value) > -1)
    });
  });
});

function setUserReceiver(userName) {
  userReceiver = usersList.find(user => user.name === userName);
  userReceiver.conver_id = createConverId(userReceiver.name, sender);
}

function createConverId (receiverId, senderId) {

  return [receiverId, senderId].sort().join('_');
}

function formatTime (datetime) {

  return moment(datetime).format('h:mm A');
}

function formatFullTime (datetime) {

  return moment(datetime).format('D/M/YYYY h:mm a');
}

function formatString(string) {
  
  return string.split('.').join('_');
}

function sanitize(input) {

  return input.replace(/<(|\/|[^>\/bi]|\/[^>bi]|[^\/>][^>]+|\/[^>][^>]+)>/g, '');
}

function addPrefix(string, prefix = "erp_terappps") {

  return [prefix, string].join('');
}

function removePrefix(string, prefix = "erp_terappps") {

  if (string) {
    return string.split(prefix).join('');  
  }

  return '';
}
