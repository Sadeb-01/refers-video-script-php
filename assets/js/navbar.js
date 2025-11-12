let navlist = document.getElementById('navlist');
let menuicon = document.getElementById('menuicon');
let searchicon = document.getElementById('searchicon');
let search_form_mobile = document.getElementById('search-form-mobile');
let btnnavlist = document.getElementById('btnnavlist');
let closebtn = document.getElementById('closebtn');
let profileicon = document.getElementById('profileimgae');
let modalheader = document.getElementById('modalheader');
let noti_modal = document.getElementById('noti_modal');
let notification_btn = document.getElementById('notification_btn');

if (menuicon) {
    menuicon.addEventListener('click', function () {
        navlist.classList.toggle('open');
    })
}

if (searchicon) {
    searchicon.addEventListener('click', function () {
        search_form_mobile.classList.toggle('formopen');
        btnnavlist.classList.toggle('display-none');
        navlist.classList.toggle('left-minus');
    })
}

if (closebtn) {
    closebtn.addEventListener('click', function () {
        search_form_mobile.classList.toggle('formopen');
        btnnavlist.classList.toggle('display-none');
        navlist.classList.toggle('left-minus');
    })
}

if (profileicon) {
    profileicon.addEventListener('click', () => {
        noti_modal.classList.add('modalclose');
        modalheader.classList.toggle('modalopen');
        modalheader.classList.remove('modalclose');
    })
}



if (profileicon) {
    // Add event listener to close the modal when clicking outside of it
    document.addEventListener('click', function (event) {
        // Check if the clicked element is not inside the modal
        if (!modalheader.contains(event.target) && !profileicon.contains(event.target)) {
            modalheader.classList.remove('modalopen');
        }
        if (!noti_modal.contains(event.target) && !notification_btn.contains(event.target)) {
            noti_modal.classList.remove('modalopen');
        }
    });

}
if(notification_btn){
    notification_btn.addEventListener('click', () => {
        modalheader.classList.add('modalclose');
        noti_modal.classList.toggle('modalopen');
        noti_modal.classList.remove('modalclose');
    })
}
