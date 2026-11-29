$(document).on('click', '#loginbutton', function(){

    let email = $('#email').val();
    let password = $('#password').val();

    if(email == ''){
        alert('Please enter your email');
    } 
    else if(password == ''){
        alert('Please enter your password');
    } 
    else {
        let obj = {
            email: email,
            password: password,
        };
        $.post(BASE_URL+"adminlogin/login",obj,function(resp){
            let fb = JSON.parse(resp);
            if(fb.status == 'true'){
                window.location.href = BASE_URL+'/admin';
            } else {
                alert('Username and Password does not match');
            }
        })
    }

});