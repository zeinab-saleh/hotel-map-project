// REGISTER




async function register(){
    try {
        const name = document.getElementById("name").value;
        const email = document.getElementById("email").value;
        const password = document.getElementById("password").value;
        const confirm = document.getElementById("confirm_password").value;

        let res = await fetch("http://127.0.0.1:9000/api/register",{
            method:"POST",
            headers:{'Content-Type':'application/json'},
            body: JSON.stringify({
                name: name,
                email: email,
                password: password,
                password_confirmation: confirm
            })
        });

        let data = await res.json();
        console.log(res.status, data);

        if(!res.ok){
            alert("Registration failed: " + JSON.stringify(data.errors));
            return;
        }

        localStorage.token = data.token;
        location.href="/login"; 
    } catch(e){
        alert("Network error: " + e.message);
    }
}

async function login(){
    const email = document.getElementById("email").value;
    const password = document.getElementById("password").value;

    try {
        let res = await fetch("http://127.0.0.1:9000/api/login",{
            method:"POST",
            headers:{
                'Content-Type':'application/json',
                'Accept':'application/json'
            },
            body:JSON.stringify({email,password})
        });

        let data = await res.json();
        console.log(res.status, data); // ⬅️ مهم نشوف هنا إذا نجح

        if(!res.ok){
            alert("Login failed: " + JSON.stringify(data.errors || data.message));
            return;
        }

        localStorage.token = data.token; // ⬅️ حفظ التوكن
        location.href="/map";       // ⬅️ يروح على map
    } catch(e){
        alert("Network error: " + e.message);
    }
}