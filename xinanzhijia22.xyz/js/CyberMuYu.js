var c = 0;
var outputElement = localStorage.getItem('count');
// outputElement.textContent = c;
var audio = new Audio(".././assets/audio/muyu.mp3");

window.onload = function () {
    // 页面所有资源加载完成后自动调用count()函数
    count();
    bgm();
}
function bgm(){
    var audio1 = new Audio("./assets/audio/dabeizhou1.mp3")
    audio1.loop = true; // 设置循环播放
    audio1.play(); // 自动播放
}
function setting(){

}
function muyu() {
    // 获取木鱼图片元素
    var muyuImg = document.querySelector('.container img');

    // 添加CSS类以启动动画
    muyuImg.classList.add('click');

    // 在一段时间后移除CSS类，以便再次触发动画
    setTimeout(function() {
        muyuImg.classList.remove('click');
    }, 50);
}

function gongde() {
    // 获取用于显示功德+1的文本元素
    let node = document.querySelector(".text");
    let newNode = document.createElement("span");
    newNode.textContent = '功德+1';

    // 设置随机颜色
    var randomColor = getRandomColor();
    newNode.style.color = randomColor;

    node.appendChild(newNode);
    setTimeout(function (){
        newNode.remove();
    },1500)
}

// 生成随机颜色的辅助函数
function getRandomColor() {
    var letters = '0123456789ABCDEF';
    var color = '#';
    for (var i = 0; i < 6; i++) {
        color += letters[Math.floor(Math.random() * 16)];
    }
    return color;
}

function sound(){
    if (audio.paused){
        audio.play();
    }else{
        audio.pause();
        audio.currentTime = 0;
        audio.play();
    }
}

function count(num = 0){
    if(num)c++;//e = 0时载入页面全局调用 e = 1加e
    if (window.localStorage){
        if (localStorage.getItem("count") == null){
            localStorage.setItem("count",0);
        }else {
            if (!num) {
                c = localStorage.getItem('count');
            }else {
                localStorage.setItem("count", c);
            }
        }
        let node = document.querySelector(".count");
        node.innerHTML = "您的功德：" + c;
    }

}
function knocking() {
    muyu();
    gongde();
    sound();
    count(1);
}
//目前还能想到的：悬停功德数字体放大，调出设置按钮