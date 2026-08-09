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
