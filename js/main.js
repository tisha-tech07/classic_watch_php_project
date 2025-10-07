function validate() {
        
    var nm = document.getElementById('name').value;
    var address = document.getElementById('address').value;
    var city = document.getElementById('city').value;
    var zip = document.getElementById('pincode').value;
    var dob = document.getElementById('birthdate').value;
    var mobile = document.getElementById('phonenumber').value;
    var email = document.getElementById('email').value;
    var pass = document.getElementById('pass').value;
    var scode = document.getElementById('scode').value;

        if (nm == "") {
            document.getElementById('fname').innerHTML="*Please Enter your Name"
            document.getElementById('fname').style.color="red"
            return false;

        }
        if (address == "") {
            document.getElementById('add').innerHTML="*Please Enter your Address"
            document.getElementById('add').style.color="red"
            return false
        }
        if (city == "") {
            document.getElementById('cty').innerHTML="*Please Enter your City"
            document.getElementById('cty').style.color="red"
            return false
        }
        if (zip == "") {
            document.getElementById('pin').innerHTML="*Please Enter your Pincode"
            document.getElementById('pin').style.color="red"
            return false
        }
        if (dob == "") {
            document.getElementById('dob').innerHTML="*Please Enter your Birthdate"
            document.getElementById('dob').style.color="red"
            return false
        }
        if (mobile == "") {
            document.getElementById('mobile').innerHTML="*Please Enter your Mobile Number"
            document.getElementById('mobile').style.color="red"
            return false
        }
        if (email == "") {
            document.getElementById('email_id').innerHTML="*Please Enter your Email Id"
            document.getElementById('email_id').style.color="red"
            return false
        }
        if (pass == "") {
            document.getElementById('password').innerHTML="*Please Enter your Password"
            document.getElementById('password').style.color="red"
            return false
        }
        if (scode == "") {
            document.getElementById('scode').innerHTML="*Please Enter your Secret Code"
            document.getElementById('scode').style.color="red"
            return false
        }
    
    }
