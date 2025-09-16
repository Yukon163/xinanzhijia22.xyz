function building(){
    alert('正在努力建设中...');
}

function findFiles() {
    fetch('../toolawd/find_user_files.php')
        .then(res => res.json())
        .then(data => {
            if (data.error) {
                alert("错误：" + data.error);
            } else {
                alert("查找结果：\n" + data.result); // 这里 result 可能是 undefined
            }
        })
        .catch(err => {
            alert("请求失败：请联系管理员");
            // alert("请求失败：" + err);
        });
}

// document.getElementById('uploadForm').addEventListener('submit', function (e) {
//     e.preventDefault();
    
//     // 获取文件
//     var fileInput = document.getElementById('fileInput');
//     var file = fileInput.files[0];
//     // 创建一个 FormData 对象，用于发送文件数据
//     var formData = new FormData();
//     formData.append('file', file);
//     // 发送文件数据到服务器（在这里你可以使用AJAX或其他方式）
//     // 这里只是一个简单的演示
//     // 你需要将上传文件的URL替换为实际的服务器端处理文件的URL
//     var xhr = new XMLHttpRequest();
//     xhr.open('POST', '/upload', true);
//     xhr.onload = function () {
//         // 上传完成后的处理逻辑
//         console.log('文件上传成功');
//     };
//     xhr.send(formData);
// });
