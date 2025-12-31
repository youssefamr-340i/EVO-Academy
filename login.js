function fun(event) {
            var email = document.getElementById("username").value;
            var password = document.getElementById('password').value;

            if (email == 'mo@gmail.com' && password == '123') {
                alert("Success!");
                window.location.assign("travel.html");
                return false;
            } else {
                alert("Wrong credentials");
                return false;
            }
        }