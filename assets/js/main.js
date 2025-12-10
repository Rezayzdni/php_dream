var flagValidation = true;



function validation(){

  
  let userName = document.querySelector("#userName").value.trim();
  let passWord = document.querySelector("#passWord").value.trim();
  let phoneNumber = document.querySelector("#phoneNumber").value.trim();
  let email = document.querySelector("#email").value.trim();

    if(!userName){
        document.querySelector("#userName").classList.add("is-invalid");
        flagValidation = false;
    }else{
        document.querySelector("#userName").classList.remove("is-invalid");
        document.querySelector("#userNameFeedbackEmpty").style.display = 'none';
    }

    if(userName.length < 3){
      document.querySelector("#userName").classList.add("is-invalid");
      flagValidation = false;
    }else{
      document.querySelector("#userName").classList.remove("is-invalid");
        document.querySelector("#userNameFeedbackLess").style.display = 'none';
    }

    if(userName && userName.length >= 6){
      document.querySelector("#userName").classList.add("is-valid");
      flagValidation = true;
    }


   if(!email){
        document.querySelector("#email").classList.add("is-invalid");
        flagValidation = false;
    }else{
        document.querySelector("#email").classList.remove("is-invalid");
        document.querySelector("#emailFeedbackEmpty").style.display = 'none';
    }

    if(email){
      document.querySelector("#email").classList.add("is-valid");
      flagValidation = true;
    }

  

    if(!passWord){
        document.querySelector("#passWord").classList.add("is-invalid");
        flagValidation = false;
    }else{
        document.querySelector("#passWord").classList.remove("is-invalid");
        document.querySelector("#passWordFeedbackEmpty").style.display = 'none';
    }

    if(passWord.length < 8){
        document.querySelector("#passWord").classList.add("is-invalid");
        flagValidation = false;
    }else{
        document.querySelector("#passWord").classList.remove("is-invalid");
        document.querySelector("#passWordFeedbackLess").style.display = 'none';
    }

    if(passWord && passWord.length >= 4){
      document.querySelector("#passWord").classList.add("is-valid");
      flagValidation = true;
    }


    if(!phoneNumber){
        document.querySelector("#phoneNumber").classList.add("is-invalid");
        flagValidation = false;
    }else{
        document.querySelector("#phoneNumber").classList.remove("is-invalid");
        document.querySelector("#phoneNumberFeedbackEmpty").style.display = 'none';
    }

    if(phoneNumber.length != 11){ 
      
      
        document.querySelector("#phoneNumber").classList.add("is-invalid");
        flagValidation = false;
    }else{
      
        document.querySelector("#phoneNumber").classList.remove("is-invalid");
        document.querySelector("#phoneNumberFeedbackLength").style.display = 'none';
    }

    if(phoneNumber.charAt(0) != '0'){
        document.querySelector("#phoneNumber").classList.add("is-invalid");
        flagValidation = false;
    }else{
        document.querySelector("#phoneNumber").classList.remove("is-invalid");
        document.querySelector("#phoneNumberFeedbackStart").style.display = 'none';
    }

    if(phoneNumber && phoneNumber.length == 11 && phoneNumber.charAt(0) == '0'){
      document.querySelector("#phoneNumber").classList.remove("is-valid");
      flagValidation = true;
    }

    return flagValidation;
}


function validationLogin() {
  const userNameEl = document.querySelector("#username");
  const passWordEl = document.querySelector("#password");

  const userName = userNameEl ? userNameEl.value.trim() : "";
  const passWord = passWordEl ? passWordEl.value.trim() : "";

  let ok = true;

  const feedEmpty = document.querySelector("#userNameFeedbackEmpty");
  const feedLess = document.querySelector("#userNameFeedbackLess");
  
  if (!userName) {
    if (userNameEl) userNameEl.classList.add("is-invalid");
    if (feedEmpty) feedEmpty.style.display = "block";
    ok = false;
  } else {
    if (userNameEl) {
      userNameEl.classList.remove("is-invalid");
      if (feedEmpty) feedEmpty.style.display = "none";

      // mark valid if long enough (UX)
      if (userName.length >= 6) {
        userNameEl.classList.add("is-valid");
      } else {
        userNameEl.classList.remove("is-valid");
      }

      if (userName.length < 3) {
        userNameEl.classList.add("is-invalid");
        if (feedLess) feedLess.style.display = "block";
        ok = false;
      } else {
        if (feedLess) feedLess.style.display = "none";
      }
    }
  }

  // Password checks
  if (!passWord) {
    if (passWordEl) passWordEl.classList.add("is-invalid");
    ok = false;
  } else {
    if (passWordEl) {
      passWordEl.classList.remove("is-invalid");
      const passEmpty = document.querySelector("#passWordFeedbackEmpty");
      if (passEmpty) passEmpty.style.display = "none";

      if (passWord.length < 8) {
        passWordEl.classList.add("is-invalid");
        const passLess = document.querySelector("#passWordFeedbackLess");
        if (passLess) passLess.style.display = "block";
        ok = false;
      } else {
        passWordEl.classList.remove("is-invalid");
        const passLess = document.querySelector("#passWordFeedbackLess");
        if (passLess) passLess.style.display = "none";
        passWordEl.classList.add("is-valid");
      }
    }
  }

  return ok;
}

function getDataLoading(count){
  for (let index = 1; index <= count; index++) {
    document.querySelector(".main-loading").innerHTML +=`<div class="col-lg-3 my-3">
                    <div class="card" aria-hidden="true">
                    <div class="w-100 placeholder-glow">
                        <span class="placeholder col-12" style="height: 150px;"></span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title placeholder-glow">
                            <span class="placeholder col-12"></span>
                        </h5>
                        <p class="card-text placeholder-glow">
                            <span class="placeholder col-6"></span>
                        </p>

                    </div>
                </div>
            </div>`;

  }
  

}

async function getData(){
  getDataLoading(12);
  let fetchData = await fetch("https://fakestoreapi.com/products", {
    method : "GET",
  });

  let res = await fetchData.json();
  document.querySelector(".main-loading").remove();
  if(res){
      res.forEach((item) => {
      document.querySelector(".res-index").innerHTML += `
        <div class="col-lg-3 my-3">
            <div class="card">

            
            <a href="single-product.php?id=${item.id}" target="_blank">
                <img src="${item.image}" class="card-img-top" alt="${item.title}">
            </a>
                <div class="card-body">
                <p class="card-text text-truncate">${item.title}</p>
                <p class="card-text">price : ${item.price}</p>
                
            </div>
        </div>`;
    })
    }

}


var singleData;

async function getDataSingle() {
    let searchParams = new URLSearchParams(window.location.search);
    let id = searchParams.get("id");
    let fetchData = await fetch(`https://fakestoreapi.com/products/${id}`, {
    method : "GET",
  });

  singleData = await fetchData.json();
  if(singleData){
      
      document.querySelector(".res-single").innerHTML += `
        <div class="col-lg-8 mx-auto my-3">
            <div class="card">
                <img src="${singleData.image}" class="card-img-top" alt="${singleData.title}">
                <div class="card-body">
                <h5 class="card-title text-truncate">${singleData.title}</h5>
                <span class="badge text-bg-primary">${singleData.category}</span>
                <p>${singleData.description}</p>
                <p class="card-text">price : ${singleData.price}</p>

                <div class="btn-group btn-group-sm" role="group" aria-label="Small button group">
                <button type="button" class="btn btn-outline-primary" onclick="calc('-')"><i class="fa-solid fa-minus"></i></button>
                <input readonly id="quanitity-input" type="text" value="0">
                <button type="button" class="btn btn-outline-primary" onclick="calc('+')"><i class="fa-solid fa-plus"></i></button>
                </div>

                <button class="btn btn-success" onclick="addToCart()">Add to cart</button>
                
            </div>
        </div>`;
    
    }
  

    
}



function addToCart(){
    var logged = (typeof window.isLoggedIn !== 'undefined') ? window.isLoggedIn : false;
    // PHP may emit the boolean as a JS literal true/false or the string 'true' depending on how it's printed.
    // Normalize it:
    if (logged === 'false' || logged === false || logged === '0' || !logged) {
        // Redirect unauthenticated user to registration page (or login page).
        // Preserve the current page so you can redirect back after register/login.
        var next = encodeURIComponent(window.location.pathname + window.location.search);
        // If you prefer to send to login page instead, change register.php -> login.php
        window.location.href = 'register.php?next=' + next;
        return;
    }

    const wrappedToast = document.getElementById('toast-addToCart');  //toast-addToCart is defined in single-product.html
    const toastBootstrap = bootstrap.Toast.getOrCreateInstance(wrappedToast); 
    singleData = Object.assign(singleData, { order_quantity: quanitity });
    let cartItems = localStorage.getItem("cartItems") ? JSON.parse(localStorage.getItem("cartItems")) : [];
    let findProduct = cartItems.find(item => item.id == singleData.id);
    if(findProduct){
        wrappedToast.classList.add('bg-danger');
        document.querySelector('#toast-addToCart .toast-body').innerText = 'This product is in the shopping cart.';
        toastBootstrap.show();
        return;
    }
    cartItems.push(singleData);
    localStorage.setItem("cartItems", JSON.stringify(cartItems));
    wrappedToast.classList.add('bg-success');
    document.querySelector('#toast-addToCart .toast-body').innerText = 'Product added to cart.';
    countItemCard();
    toastBootstrap.show();
}

var quanitity = 0;

function calc(operator){
    
    if(operator == '+'){
        quanitity +=1;
    }

    if(operator == '-' && quanitity != 0){
        quanitity -=1;
    }

    document.querySelector("#quanitity-input").value = quanitity
}



function countItemCard(){
    let cartItemsCount = localStorage.getItem("cartItems") ? JSON.parse(localStorage.getItem("cartItems")).length : 0;
    document.querySelector("#count-cart").innerText = cartItemsCount;
}

countItemCard();


function getDataCart(){
    let cartItems = localStorage.getItem("cartItems") ? JSON.parse(localStorage.getItem("cartItems")) : [];
    if(cartItems.length==0){
        document.querySelector('.res-cart').innerHTML = `<div class="container">
                <div class="row">
                    <div class="d-flex flex-column align-items-center justify-content-center mt-5 col-lg-12">
                    <img class="my-5" src="assets/images/empty_basket.jpg" alt="...">
                    <p class="h1">Your shopping cart is empty.</p>
                </div>
                </div>
            </div>`;
    }else{
        cartItems.forEach((item) => {
        document.querySelector(".res-cart").innerHTML += `
            <div class="col-lg-3 my-3">
                <div class="card">
                <i id="close" class="fa-regular fa-rectangle-xmark fa-2x p-2" onclick="removeItemCart(this,${item.id})"></i>
                <a href="single-product.php?id=${item.id}" target="_blank">
                    <img src="${item.image}" class="card-img-top" alt="${item.title}">
                </a>
                    <div class="card-body">
                    <h5 class="card-title text-truncate">${item.title}</h5>
                    <p class="card-text">price : ${item.price}</p>
                    
                </div>
            </div>`;
    })
    }
    
}




function removeItemCart(field, productId){
    let itemCart = JSON.parse(localStorage.getItem("cartItems"));
    let filterData = itemCart.filter(item=> item.id != productId);
    localStorage.setItem("cartItems", JSON.stringify(filterData));
    countItemCard();
    field.parentElement.parentElement.remove();
    if(!filterData.length){
        document.querySelector('.res-cart').innerHTML = `<div class="container">
                <div class="row">
                    <div class="d-flex flex-column align-items-center justify-content-center mt-5 col-lg-12">
                    <img class="my-5" src="assets/images/empty_basket.jpg" alt="...">
                    <p class="h1">Your shopping cart is empty.</p>
                </div>
                </div>
            </div>`;
    }
}



document.addEventListener('DOMContentLoaded', () => {
  const p = window.location.pathname;
  if (p.endsWith('/') || p.includes('index.php') ) {
    if (typeof getData === 'function') getData();
  } else if (p.includes('cart.php')) {
    if (typeof getDataCart === 'function') getDataCart();
  }

  if (p.endsWith('/single-product.php') || p.includes('single-product.php')) {
      // call the existing getDataSingle() which reads id from URL itself
      if (typeof getDataSingle === 'function') {
        getDataSingle();
      }
  }


});


addEventListener("DOMContentLoaded", () =>{
    
    if(window.location.pathname.includes("dashboard")){
        let listItems = document.querySelectorAll(".reg-date");
        
        listItems.forEach(item=>{
            item.innerText = moment(item.innerText, 'YYYY/MM/DD').locale('fa').format('YYYY/MM/DD');
             
        })
    }
})

let currentRow = null;

function showModalRemoveUser(ev, idUser,user_name){

    currentRow = ev.target.closest('tr');  
    let titleModal = document.querySelector("#myModal .modal-title");
    titleModal.innerText = `are you sure you want to delete user ${user_name}?`;
    let bodyModal = document.querySelector("#myModal .modal-body");
    bodyModal.innerHTML = `<button class="btn btn-danger" onclick="confirmRemoveUser(${idUser})">delete</button>
                            <button class="btn btn-secondary" data-bs-dismiss="modal">cancel</button>`;
    const modal = new bootstrap.Modal(document.getElementById('myModal'));

    document.querySelector("#myModal")._instance = modal; 

    
    modal.show();

}


  function showModalMakeAdmin(ev, idUser, user_name) {
    currentRow = ev.target.closest('tr');
    let titleModal = document.querySelector("#myModal .modal-title");
    titleModal.innerText = `Are you sure you want to make ${user_name} an admin?`;
    let bodyModal = document.querySelector("#myModal .modal-body");
    bodyModal.innerHTML = `<button class="btn btn-primary" onclick="confirmMakeAdmin(${idUser})">Make Admin</button>
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>`;
    const modal = new bootstrap.Modal(document.getElementById('myModal'));
    document.querySelector("#myModal")._instance = modal;
    modal.show();
  }


  async function confirmMakeAdmin(idUser){
    let formData = new FormData();
    formData.append('id', idUser);
    let res = await fetch(`api/make-admin.php`, {
      method: "POST",
      body: formData
    });
    let data;
    try {
      data = await res.json();
    } catch (e) {
      alert('Server error while promoting user');
      return;
    }

    let modalEl = document.querySelector("#myModal");
    let modalInstance = bootstrap.Modal.getInstance(modalEl) || modalEl._instance;

    if(data.status == 'success'){
      modalInstance.hide();

      modalEl.addEventListener('hidden.bs.modal', () => {   // update row when modal is closed
        if(currentRow){
          const tds = currentRow.querySelectorAll('td');
          if(tds && tds.length > 6){
            // update role column (7th td)
            tds[6].innerText = 'admin';
            // remove Make Admin button/form from action column (8th td)
            const actionCell = tds[7];
            if(actionCell){
              // remove Make Admin button (we add data-make-admin on server markup)
              const makeBtn = actionCell.querySelector('[onclick^="showModalMakeAdmin"]');
              if(makeBtn) makeBtn.remove();

              // remove Delete button (if present) — it uses showModalRemoveUser onclick
              const deleteBtn = actionCell.querySelector('[onclick^="showModalRemoveUser"]');
              if(deleteBtn) deleteBtn.remove();
            }
          }
          currentRow = null;
        }
      }, { once : true});
    }else{
      alert(data.message || 'Error promoting user');
    }
  }


async function confirmRemoveUser(idUser){
    let formData = new FormData();
    formData.append('id', idUser); 
    let res = await fetch(`api/remove-user.php`, {
        method:"POST",
        body: formData
    });
    let data = await res.json();
    let modalEl = document.querySelector("#myModal");
    let modalInstance = bootstrap.Modal.getInstance(modalEl) || modalEl._instance; 
  

    if(data.status == 'success'){
        modalInstance.hide();

        modalEl.addEventListener('hidden.bs.modal', () => {   //remove row when modal is closed
            if(currentRow){
                currentRow.remove();
                currentRow = null;
            }
        }, { once : true});  
    }else{
        alert("Error deleting user");
    }
    
}

function prevImg(ev){
  let imgPrev = document.querySelector('#profilePreview');
  imgPrev.src  = URL.createObjectURL(ev.target.files[0]);
  imgPrev.onload = function(){
    URL.revokeObjectURL(imgPrev.src);
  }
}

async function editUser(userID) {
  let userFormData = new FormData();
  userFormData.append('user_id', userID);
  userFormData.append('username', document.querySelector('#username').value.trim());
  userFormData.append('email', document.querySelector('#email').value.trim());
  userFormData.append('phoneNumber', document.querySelector('#phoneNumber').value.trim());
  userFormData.append('profile_img', document.querySelector('#profile_img') ? document.querySelector('#profile_img').files[0] : '');

  try {
    let res = await fetch(`api/edit-user.php`, {
      method: "POST",
      body: userFormData
    });

    let data = await res.json();

    const alertHTML = data.type === 'success' ? `
      <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
        <strong>Done!</strong> Profile updated successfully
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>` : `
      <div class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
        <strong>Error!</strong> An error occurred
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>`;

    document.body.insertAdjacentHTML('beforeend', alertHTML);
  } catch (error) {
    console.error('Error:', error);
    const errorHTML = `
      <div class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
        <strong>Error!</strong> An unexpected error occurred
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>`;
    document.body.insertAdjacentHTML('beforeend', errorHTML);
  }
}









