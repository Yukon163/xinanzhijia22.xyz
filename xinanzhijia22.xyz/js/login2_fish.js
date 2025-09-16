// builing函数
function building(){
    alert('正在努力建设中...');
}



// document.getElementById("signUpButton").addEventListener("click", function(event) {
//         event.preventDefault(); // 阻止按钮的默认提交行为
//         document.getElementById("form1").submit(); // 手动提交第一个表单
//         document.getElementById("myForm").submit(); // 手动提交第二个表单
//     });


function submitForm1(event) {
        event.preventDefault(); // 阻止表单默认提交行为

        var username = document.getElementById("username2").value;
        var password = document.getElementById("password2").value;
        // var email = document.getElementById("email").value;
        var verificationCode = document.getElementById("verificationCode").value;

        // 构造要发送的数据
        var formData = new FormData();
        formData.append("username2", username);
        formData.append("password2", password);
        // formData.append("email", email);
        formData.append("sendmail", verificationCode);
        formData.append("formNum",1)

        // 使用fetch或XMLHttpRequest将数据发送到后端
        fetch("../index.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            console.log(data); // 可以在控制台输出服务器返回的数据
        })
        .catch(error => {
            console.error("Error:", error);
        });
    }
// 
function submitForm(event) {
        event.preventDefault(); // 阻止表单的默认提交行为

        // 在这里可以根据需要进行其他操作，比如异步提交表单数据等
        // 获取 email 的值
      const emailValue = document.querySelector('input[name="email"]').value;
    //   const sendmailValue = document.querySelector('input[name="sendmail"]').value;
        
        // 设置发送的数据
      const data = new FormData();
      data.append('email', emailValue);
      data.append('formNum',0)
    //   data.append('sendmail', sendmailValue);
        fetch('../index.php', {
            method: 'POST',
            body: data
        })
        .then(function(response) {
            // 处理服务器响应
            console.log('提交成功');
            return false;
        })
        .catch(function(error) {
            // 处理错误情况
            console.log('提交失败');
        });
    }

// signup\in切换有关函数
// const  loginsec=document.querySelector('.login-section')
const loginlink = document.querySelector('.login-link')
const registerlink = document.querySelector('.register-link')

/*registerlink.addEventListener('click',()=>{
    loginsec.classList.add('active')
})*/
function active_SignUp() {
    const loginsec = document.querySelector('.login-section')
    loginsec.classList.add('active')
}

function active_SignIn() {
    const loginsec = document.querySelector('.login-section')
    loginsec.classList.remove('active')
}

 var btn = document.querySelector('button');
        var time = 2;
        btn.addEventListener('click',function(){
            btn.disabled = true;         //这里的disabled属性不像css中一样的写法 而是直接等于true
            btn.innerHTML = '还剩'+(time+1)+'秒';  //解决点了按钮之后的延迟   其中  "time+1"  解决了第一秒延迟
            var timer = setInterval(function(){
                if(time==0){
                    clearInterval(timer);
                    btn.disabled = false;
                    btn.innerHTML = '发送';
                    time = 2;
                }else{
                    btn.innerHTML = '还剩'+time+'秒';
                    time--;
                }
 
            },1000);
        })

// 搜索框有关函数
var IsSearching = false;

function searchinput() {
    event.preventDefault();

    var inputElement = document.getElementById("searchInput");
    var searchBarElement = document.querySelector(".search-bar");
    if (!IsSearching) {
        // 第一次点击，取消提交
        inputElement.disabled = false;
        searchBarElement.style.border = "2px solid #fff";
        inputElement.placeholder = "请在登录后使用...";
        IsSearching = true; // 将状态改为可提交
        searchBarElement.style.width = "250px";
    } else {
        // 第二次点击，恢复可提交状态
        inputElement.disabled = true;
        searchBarElement.style.width = "40px";

        setTimeout(() => {
            inputElement.placeholder = "";
        }, 400);
        setTimeout(() => {
            searchBarElement.style.border = "none";
        }, 400); // 这里设置延时为1秒，让这个操作在第一个操作之后执行

        IsSearching = false; // 将状态改为不可提交
    }
}
// function sendVerificationCode() {
//         // 获取输入框中的值
//         const verificationCode = document.getElementById("verificationCode").value;

//         // 创建一个表单数据对象
//         const formData = new FormData();
//         formData.append("verification_code", verificationCode);

//         // 发送POST请求到后端
//         fetch("index.php", {
//             method: "POST",
//             body: formData
//         })
//         .then(response => response.json()) // 如果需要处理后端返回的响应数据，可以在这里添加处理逻辑
//         .catch(error => console.error("Error:", error));
//     }
window.onload = function() {
        // 获取输入框
        const input = document.getElementById("verificationCode");
        // 清空输入框的值
        input.value = "";
    };
function sendVerificationCode() {
        // 获取输入框中的值
        const verificationCode = document.getElementById("verificationCode").value;

        // 获取所有需要提交的输入框
        const inputElements = document.querySelectorAll('.yanzhengma input[type="text"]');

        // 检查所有输入框是否为空
        let isEmpty = false;
        inputElements.forEach(input => {
            if (input.value.trim() === '') {
                isEmpty = true;
            }
        });

        // 如果有输入框为空，则不提交表单
        if (isEmpty) {
            alert("请填写所有输入框后再提交");
        } else {
            // 创建一个表单数据对象
            const formData = new FormData();
            formData.append("verification_code", verificationCode);

            // 将其他输入框的值也添加到表单数据对象
            inputElements.forEach(input => {
                formData.append(input.name, input.value);
            });

            // 发送POST请求到后端
            fetch("../index.php", {
                method:"POST",
                body: formData
            })
            .then(response => response.json()) // 如果需要处理后端返回的响应数据，可以在这里添加处理逻辑
            // .catch(error => console.error("Error:", error));
        }
    }
    
//  var btn = document.querySelector('button');
//         var time = 2;
//         btn.addEventListener('click',function(){
//             btn.disabled = true;         //这里的disabled属性不像css中一样的写法 而是直接等于true
//             btn.innerHTML = '还剩'+(time+1)+'秒';  //解决点了按钮之后的延迟   其中  "time+1"  解决了第一秒延迟
//             var timer = setInterval(function(){
//                 if(time==0){
//                     clearInterval(timer);
//                     btn.disabled = false;
//                     btn.innerHTML = '发送';
//                     time = 2;
//                 }else{
//                     btn.innerHTML = '还剩'+time+'秒';
//                     time--;
//                 }
 
//             },1000);
//         })