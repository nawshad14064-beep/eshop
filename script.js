function changeView() {
  var signUpBox = document.getElementById("signUpBox");
  var signInBox = document.getElementById("signInBox");

  signUpBox.classList.toggle("d-none");
  signInBox.classList.toggle("d-none");
}

function signUp() {
  var fname = document.getElementById("fname");
  var lname = document.getElementById("lname");
  var email = document.getElementById("email");
  var password = document.getElementById("password");
  var mobile = document.getElementById("mobile");
  var gender = document.getElementById("gender");

  var f = new FormData();
  f.append("f", fname.value);
  f.append("l", lname.value);
  f.append("e", email.value);
  f.append("p", password.value);
  f.append("m", mobile.value);
  f.append("g", gender.value);

  var request = new XMLHttpRequest();

  request.onreadystatechange = function () {
    if (request.readyState == 4 && request.status == 200) {
      var response = request.responseText;
      //  alert(response);

      if (response == "success") {
        document.getElementById("msg").innerHTML = "Register Successfull!";
        document.getElementById("msg").className = "alert alert-success";
        document.getElementById("msgdiv").className = "d-block";
      } else {
        document.getElementById("msg").innerHTML = response;
        document.getElementById("msgdiv").className = "d-block";
      }
    }
  };
  request.open("POST", "signupProcess.php", true);
  request.send(f);
}

function signIn() {
  var email = document.getElementById("email2");
  var password = document.getElementById("password2");
  var remeberMe = document.getElementById("rememberMe");

  var f = new FormData();
  f.append("e", email.value);
  f.append("p", password.value);
  f.append("r", remeberMe.checked);

  var request = new XMLHttpRequest();

  request.onreadystatechange = function () {
    if (request.readyState == 4 && request.status == 200) {
      var response = request.responseText;

      if (response == "success") {
        window.location = "home.php";
      } else {
        document.getElementById("msg1").innerHTML = response;
        document.getElementById("msgdiv1").className = "d-block";
      }
    }
  };
  request.open("POST", "signinProcess.php", true);
  request.send(f);
}

var forgotPasswordModal;

function forgotPassword() {
  var email = document.getElementById("email2").value;

  var request = new XMLHttpRequest();
  request.onreadystatechange = function () {
    if (request.readyState == 4 && request.status == 200) {
      var response = request.responseText;

      if (response == "success") {
        alert("Verification code sent to your email. Please check your Email");
        var modal = document.getElementById("fpmodal");
        forgotPasswordModal = new bootstrap.Modal(modal);
        forgotPasswordModal.show();
      } else {
        document.getElementById("msg1").innerHTML = response;
        document.getElementById("msgdiv1").className = "d-block";
      }
    }
  };
  request.open("GET", "forgotPasswordProcess.php?e=" + email, true);
  request.send();
}

function showPassword1() {
  var textfield = document.getElementById("np");
  var button = document.getElementById("npb");

  if (textfield.type == "password") {
    textfield.type = "text";
    button.innerHTML = "Hide";
  } else {
    textfield.type = "password";
    button.innerHTML = "Show";
  }
}

function showPassword2() {
  var textfield = document.getElementById("rnp");
  var button = document.getElementById("rnpb");

  if (textfield.type == "password") {
    textfield.type = "text";
    button.innerHTML = "Hide";
  } else {
    textfield.type = "password";
    button.innerHTML = "Show";
  }
}

function resetpassword() {
  var email = document.getElementById("email2").value;
  var newPassword = document.getElementById("np").value;
  var retypePassword = document.getElementById("rnp").value;
  var verification = document.getElementById("vcode").value;

  var f = new FormData();

  f.append("e", email);
  f.append("n", newPassword);
  f.append("r", retypePassword);
  f.append("v", verification);

  var request = new XMLHttpRequest();
  request.onreadystatechange = function () {
    if (request.readyState == 4 && request.status == 200) {
      var response = request.responseText;

      if (response == "success") {
        alert("Password Update Successful");
        forgotPasswordModal.hide();
        window.location = "index.php";
      } else {
        alert(response);
      }
    }
  };

  request.open("POST", "resetPasswordProcess.php", true);
  request.send(f);
}

function signout() {
  var request = new XMLHttpRequest();
  request.onreadystatechange = function () {
    if (request.readyState == 4 && request.status == 200) {
      var response = request.responseText;
      if ((response = "success")) {
        alert("Log Out Successful!");
        window.location.reload();
      }
    }
  };

  request.open("POST", "signoutProcess.php", true);
  request.send();
}
function changeProfileImg() {
  var img = document.getElementById("profileimage");

  img.onchange = function () {
    var file = this.files[0];
    var url = window.URL.createObjectURL(file);

    document.getElementById("img").src = url;
  };
}

function updateProfile() {
  var fname = document.getElementById("fname");
  var lname = document.getElementById("lname");
  var mobile = document.getElementById("mobile");
  var line1 = document.getElementById("line1");
  var line2 = document.getElementById("line2");
  var province = document.getElementById("province");
  var district = document.getElementById("district");
  var city = document.getElementById("city");
  var pcode = document.getElementById("pcode");
  var image = document.getElementById("profileimage");

  var form = new FormData();
  form.append("f", fname.value);
  form.append("l", lname.value);
  form.append("m", mobile.value);
  form.append("l1", line1.value);
  form.append("l2", line2.value);
  form.append("p", province.value);
  form.append("d", district.value);
  form.append("c", city.value);
  form.append("pc", pcode.value);
  form.append("i", image.files[0]);

  var request = new XMLHttpRequest();
  request.onreadystatechange = function () {
    if (request.readyState == 4 && request.status == 200) {
      var response = request.responseText;

      if (response == "Updated" || response == "Saved") {
        alert("Change Successfull!");
        window.location.reload();
      } else {
        alert(response);
      }
    }
  };
  request.open("POST", "userProfileUpdateProcess.php", true);
  request.send(form);
}

function addProduct() {
  var category = document.getElementById("category").value;
  var brand = document.getElementById("brand").value;
  var model = document.getElementById("model").value;
  var title = document.getElementById("title").value;

  var condition = 0;

  if (document.getElementById("b").checked) {
    condition = 1;
  } else if (document.getElementById("u").checked) {
    condition = 2;
  }

  var clr = document.getElementById("clr").value;
  var qty = document.getElementById("qty").value;
  var cost = document.getElementById("cost").value;
  var dwc = document.getElementById("dwc").value;
  var doc = document.getElementById("doc").value;
  var desc = document.getElementById("desc").value;
  var image = document.getElementById("imageuploader");

  var form = new FormData();
  form.append("ca", category);
  form.append("b", brand);
  form.append("m", model);
  form.append("t", title);
  form.append("con", condition);
  form.append("col", clr);
  form.append("q", qty);
  form.append("co", cost);
  form.append("dwc", dwc);
  form.append("doc", doc);
  form.append("de", desc);

  var file_count = image.files.length;

  for (var x = 0; x < file_count; x++) {
    form.append("image" + x, image.files[x]);
  }

  var request = new XMLHttpRequest();

  request.onreadystatechange = function () {
    if (request.readyState == 4 && request.status == 200) {
      var response = request.responseText;
      if (response == "success") {
        alert("Product Saved  Successfull!");
        window.location.reload();
      } else {
        alert(response);
      }
    }
  };
  request.open("POST", "addProductProcess.php", true);
  request.send(form);
}

function changeProductImage() {
  var image = document.getElementById("imageuploader");

  image.onchange = function () {
    var file_count = image.files.length;

    if (file_count <= 3) {
      for (var x = 0; x < file_count; x++) {
        var file = this.files[x];
        var url = window.URL.createObjectURL(file);

        document.getElementById("i" + x).src = url;
      }
    } else {
      alert(file_count + "files. Only 3 or less than 3 files are allowed");
    }
  };
}

function changeStatus(id) {
  var product_id = id;

  var f = new FormData();
  f.append("id", product_id);

  var request = new XMLHttpRequest();

  request.onreadystatechange = function () {
    if (request.readyState == 4 && request.status == 200) {
      var response = request.responseText;
      if (response == "deactivated" || response == "activated") {
        window.location.reload();
      } else {
        alert(response);
      }
    }
  };

  request.open("POST", "changeStatusProcess.php", true);
  request.send(f);
}
function short1(x) {
  //search
  var search = document.getElementById("s");

  //Active time
  var time = "0";

  if (document.getElementById("n").checked) {
    time = "1";
  } else if (document.getElementById("o").checked) {
    time = "2";
  }

  //By Quantity
  var qty = "0";
  if (document.getElementById("h").checked) {
    qty = "1";
  } else if (document.getElementById("l").checked) {
    qty = "2";
  }

  //By  Condition
  var condition = "0";
  if (document.getElementById("b").checked) {
    condition = "1";
  } else if (document.getElementById("u").checked) {
    condition = "2";
  }

  var form = new FormData();
  form.append("s", search.value);
  form.append("t", time);
  form.append("q", qty);
  form.append("c", condition);
  form.append("page", x);

  var request = new XMLHttpRequest();

  request.onreadystatechange = function () {
    if (request.readyState == 4 && request.status == 200) {
      var response = request.responseText;
      document.getElementById("sort").innerHTML = response;
    }
  };

  request.open("POST", "sortProcess.php", true);
  request.send(form);
}

function clearShort() {
  window.location.reload();
}

function sendid(id) {
  var f = new FormData();
  f.append("i", id);

  var request = new XMLHttpRequest();

  request.onreadystatechange = function () {
    if (request.readyState == 4 && request.status == 200) {
      var response = request.responseText;
      if (response == "success") {
        window.location = "updateProduct.php";
      } else {
        alert(response);
      }
    }
  };
  request.open("POST", "sendIDProcess.php", true);
  request.send(f);
}

function updateProduct() {
  var title = document.getElementById("t");
  var qty = document.getElementById("q");
  var dwc = document.getElementById("dwc");
  var doc = document.getElementById("doc");
  var description = document.getElementById("d");
  var images = document.getElementById("imageuploader");

  var form = new FormData();
  form.append("t", title.value);
  form.append("q", qty.value);
  form.append("dwc", dwc.value);
  form.append("doc", doc.value);
  form.append("d", description.value);

  var file_count = images.files.length;

  for (var x = 0; x < file_count; x++) {
    form.append("i" + x, images.files[x]);
  }

  var request = new XMLHttpRequest();

  request.onreadystatechange = function () {
    if (request.readyState == 4 && request.status == 200) {
      var response = request.responseText;

      if (response == "success") {
        alert("Product Update Successfully!!");
        window.location = "myProducts.php";
      } else {
        alert(response);
      }
    }
  };
  request.open("POST", "updateProductProcess.php", true);
  request.send(form);
}

function basicSearch(x) {
  var txt = document.getElementById("basic_search_txt");
  var catId = document.getElementById("basic_search_select");

  var f = new FormData();
  f.append("t", txt.value);
  f.append("c", catId.value);
  f.append("page", x);

  var request = new XMLHttpRequest();

  request.onreadystatechange = function () {
    if (request.readyState == 4 && request.status == 200) {
      var response = request.responseText;
      document.getElementById("basicSearchResult").innerHTML = response;
    }
  };
  request.open("POST", "basicSearchProcess.php", true);
  request.send(f);
}
function advancedSearch(x) {
  var txt = document.getElementById("t");
  var category = document.getElementById("c");
  var brand = document.getElementById("b");
  var model = document.getElementById("m");
  var condition = document.getElementById("c1");
  var color = document.getElementById("clr");
  var from = document.getElementById("pf");
  var to = document.getElementById("pt");
  var sort = document.getElementById("s");

  var f = new FormData();
  f.append("t", txt.value);
  f.append("c1", category.value);
  f.append("b", brand.value);
  f.append("m", model.value);
  f.append("c2", condition.value);
  f.append("c3", color.value);
  f.append("pf", from.value);
  f.append("pt", to.value);
  f.append("s", sort.value);
  f.append("page", x);

  var request = new XMLHttpRequest();

  request.onreadystatechange = function () {
    if (request.readyState == 4 && request.status == 200) {
      var response = request.responseText;
      document.getElementById("view_area").innerHTML = response;
    }
  };
  request.open("POST", "advancedSearchProcess.php", true);
  request.send(f);
}

function mainImg(id) {
  var sampleImg = document.getElementById("productImg" + id).src;
  var MainImg = document.getElementById("mainImg");

  MainImg.style.backgroundImage = "url(" + sampleImg + ")";
}

function check_value(qty) {
  var input = document.getElementById("qty_input");

  if (input.value <= 0) {
    alert("Quantity must be be 01 or more.");
  } else if (input.value > qty) {
    alert("Insifficent Quantity");
  }
}

function qty_inc(qty) {
  var input = document.getElementById("qty_input");

  if (input.value < qty) {
    var newValue = parseInt(input.value) + 1;
    input.value = newValue;
  } else {
    alert("Maximum Quantity has archived");
  }
}

function qty_dec() {
  var input = document.getElementById("qty_input");

  if (input.value > 1) {
    var newValue = parseInt(input.value) - 1;
    input.value = newValue;
  } else {
    alert("Minimum Quantity has archived");
    input.value = 1;
  }
}
function addToWatchlist() {
  alert("Added to Watchlist");
}

function removeFromWatchlist() {
  alert("Removed from Watchlist");
}

function addToCart(id) {
  var request = new XMLHttpRequest();

  request.onreadystatechange = function () {
    if (request.readyState == 4 && request.status == 200) {
      var response = request.responseText;
      alert(response);
    }
  };
  request.open("GET", "addToCartProcess.php?id=" + id, true);
  request.send();
}
function changeQTY(index, id) {
  var qty = document.getElementById("qty_num" + index).value;

  var request = new XMLHttpRequest();

  request.onreadystatechange = function () {
    if (request.readyState == 4 && request.status == 200) {
      var response = request.responseText;
      if (response == "success") {
        alert("Your Cart Updated");
        window.location.reload();
      } else {
        alert(response);
      }
    }
  };
  request.open(
    "GET",
    "cartQtyUpdateProcess.php?qty=" + qty + "& id=" + id,
    true
  );
  request.send();
}

function removeFromCart(id) {
  var request = new XMLHttpRequest();
  request.onreadystatechange = function () {
    if (request.readyState == 4 && request.status == 200) {
      var response = request.responseText;

      if ((response = "success")) {
        alert("Success Removed Your Cart");
        window.location.reload();
      } else {
        alert(response);
      }
    }
  };
  request.open("GET", "removeCartProcess.php?id=" + id, true);
  request.send();
}

function payNow(id) {
  var qty = document.getElementById("qty_input").value;
  var request = new XMLHttpRequest();
  request.onreadystatechange = function () {
    if (request.readyState == 4 && request.status == 200) {
      var response = request.responseText;
      var obj = JSON.parse(response);

      var mail = obj["umail"];
      var amount = obj["amount"];

      if (response == 1) {
        alert("Please Login First");
        swal("Oops!", "Please Login First!", "error");
        window.location = "index.php";
      } else if (response == 2) {
        alert("!Oops....Your Address Not Complete");
        swal("Oops!", "You need to complete your address!", "info");
        window.location = "userProfile.php";
      } else {
        //Payment ok
        // Payment completed. It can be a successful failure.
        payhere.onCompleted = function onCompleted(orderId) {
          console.log("Payment completed. OrderID:" + orderId);
          swal("Good Job!", "Payment Complete", "success");
          saveInvoice(orderId, id, mail, amount, qty);

          // Note: validate the payment and show success or failure page to the customer
        };

        // Payment window closed
        payhere.onDismissed = function onDismissed() {
          // Note: Prompt user to pay again or show an error page
          console.log("Payment dismissed");
        };

        // Error occurred
        payhere.onError = function onError(error) {
          // Note: show an error page
          console.log("Error:" + error);
        };

        // Put the payment variables here
        var payment = {
          sandbox: true,
          merchant_id: obj["mid"], // Replace your Merchant ID
          return_url: "http://localhost/eshop/singleProductView.php?id=" + id, // Important
          cancel_url: "http://localhost/eshop/singleProductView.php?id=" + id, // Important
          notify_url: "http://sample.com/notify",
          order_id: obj["id"],
          items: obj["item"],
          amount: amount + ".00",
          currency: obj["currency"],
          hash: obj["hash"], // *Replace with generated hash retrieved from backend
          first_name: obj["fname"],
          last_name: obj["lname"],
          email: mail,
          phone: obj["mobile"],
          address: obj["address"],
          city: obj["city"],
          country: "Sri Lanka",
          delivery_address: obj["address"],
          delivery_city: obj["city"],
          delivery_country: "Sri Lanka",
          custom_1: "",
          custom_2: "",
        };

        // Show the payhere.js popup, when "PayHere Pay" is clicked
        document.getElementById("payhere-payment").onclick = function (e) {
          payhere.startPayment(payment);
        };
      }
    }
  };
  request.open("GET", "buyNowProcess.php?id=" + id + "&qty=" + qty, true);
  request.send();
}

function saveInvoice(orderId, id, mail, amount, qty) {
  // alert(orderId+" "+id+" "+mail+" "+amount+" "+qty+" ");

  var form = new FormData();
  form.append("o", orderId);
  form.append("i", id);
  form.append("m", mail);
  form.append("a", amount);
  form.append("q", qty);

  var request = new XMLHttpRequest();

  request.onreadystatechange = function () {
    if (request.readyState == 4 && request.status == 200) {
      var response = request.responseText;

      if (response == "success") {
        window.location = "invoice.php?id=" + orderId;
      } else {
        swal("Oops!", response, "error");
      }
    }
  };
  request.open("POST", "saveInvoiceProcess.php", true);
  request.send(form);
}
function printInvoice() {
  var restorePage = document.body.innerHTML;
  var page = document.getElementById("page").innerHTML;
  document.body.innerHTML = page;
  window.print();
  document.body.innerHTML = page;
  window.print();
  document.body.innerHTML = restorePage;
}

var m;
function addFeedback(id) {
  var feedbackModal = document.getElementById("feedbackmodal" + id);
  m = new bootstrap.Modal(feedbackModal);
  m.show();
}

function saveFeedback(id) {
  var type;
  if (document.getElementById("type1").checked) {
    type = 1;
  } else if (document.getElementById("type2").checked) {
    type = 2;
  } else if (document.getElementById("type3").checked) {
    type = 3;
  }

  var feedback = document.getElementById("feed");

  var form = new FormData();
  form.append("pid", id);
  form.append("t", type);
  form.append("f", feedback.value);

  var request = new XMLHttpRequest();

  request.onreadystatechange = function () {
    if (request.readyState == 4 && request.status == 200) {
      var response = request.responseText;

      if (response == "success") {
        alert("Feedback Saved!");
        m.hide();
      } else {
        alert(response);
      }
    }
  };
  request.open("POST", "saveFeedbackProcess.php", true);
  request.send(form);
}

var av;
function adminVerification() {
  var email = document.getElementById("e");

  var form = new FormData();
  form.append("e", email.value);

  var request = new XMLHttpRequest();

  request.onreadystatechange = function () {
    if (request.readyState == 4 && request.status == 200) {
      var response = request.responseText;

      if (response == "success") {
        alert("Please Check Your Admin Email For Verification Code");
        var adminVerificationModal =
          document.getElementById("verificationModal");
        av = new bootstrap.Modal(adminVerificationModal);
        av.show();
      } else {
        alert(response);
      }
    }
  };
  request.open("POST", "adminVerificationProcess.php", true);
  request.send(form);
}

function verify() {
  var code = document.getElementById("vcode");

  var form = new FormData();
  form.append("v", code.value);

  var request = new XMLHttpRequest();

  request.onreadystatechange = function () {
    if (request.readyState == 4 && request.status == 200) {
      var response = request.responseText;

      if (response == "success") {
        av.hide();
        window.location = "adminPanel.php";
      } else {
        alert(response);
      }
    };
  }
  request.open("POST", "adminVerification.php", true);
  request.send(form);
}
