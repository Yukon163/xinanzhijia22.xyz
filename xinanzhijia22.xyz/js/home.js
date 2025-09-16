// 滚动到下一页
function scrollToDest(destination, duration) {
    const start = window.pageYOffset;
    const startTime = 'now' in window.performance ? performance.now() : new Date().getTime();

    const animateScroll = function(timestamp) {
        const currentTime = 'now' in window.performance ? performance.now() : new Date().getTime();
        const timeElapsed = currentTime - startTime;
        const easeInOutCubic = t => t<.5 ? 4*t*t*t : (t-1)*(2*t-2)*(2*t-2)+1;
        const runAnimation = easeInOutCubic(timeElapsed/duration);
        window.scrollTo(0, start + (destination - start) * runAnimation);
        if (timeElapsed < duration) requestAnimationFrame(animateScroll);
    };

    requestAnimationFrame(animateScroll);
}

function slideToNextPage() {
    // 使用 scrollToDest() 函数实现平滑滚动到下一页
    scrollToDest(document.getElementById('background1').offsetTop,1000);
}

// 顶部导航栏透明度修改函数
const scrollFn = function () {
    const header = document.getElementById('page-header');
    const currentTop = window.scrollY || document.documentElement.scrollTop;
    const opacity = Math.min(0.55, Math.max(0, currentTop / 500)); // 调整透明度变化范围，这里使用线性变化
    if (currentTop > 1) {
        header.style.background = "#cbd4e6";
        header.style.opacity = opacity.toString(); // 设置透明度
        header.style.color = "#000"; // 将字体颜色设置为黑色
    } else {
        header.style.background = "transparent";
        header.style.opacity = 1; // 设置透明度
        header.style.color = "#fff"; // 将字体颜色恢复为白色
    }
};

// 绑定滚动事件，当滚动发生时触发scrollFn()
window.addEventListener('scroll', scrollFn);

// 跳转到首页
function JumpToHomePage() {
    // 1. 页面跳转
    // window.location.href = ""; // 替换 "your-target-page.html" 为目标页面的 URL

    // 2. 动画滚动到页面顶部
    const isHomePage = window.location.pathname === "your-target-page.html"; // 替换 "your-target-page.html" 为目标页面的 URL
    if (!isHomePage) {
        function scrollToTop  ()  {
            const currentScroll = document.documentElement.scrollTop || document.body.scrollTop;

            if (currentScroll > 0) {
                // 计算滚动步长，这里可以调整动画速度
                const scrollStep = Math.ceil(currentScroll / 40);

                // 滚动一步
                window.scrollBy(0, -scrollStep);

                // 使用 requestAnimationFrame 递归调用函数
                requestAnimationFrame(scrollToTop);
            }
        }
    }
    // 开始动画滚动
    scrollToTop();
}

// randomText函数
document.addEventListener("DOMContentLoaded", function () {
    // 可选的文本选项数组
    const textOptions = [
        "Hello, World!",
        "Welcome to our CyberHome!",
        "夜阑卧听风吹雨，铁马冰河入梦来。",
        "22级信息安全欢迎你！"
        // "角木犹比蛟，亢金宛如龙，尾火形似虎、箕水貌若豹。",
        // 添加更多可选项...
    ];

    // 随机选择文本并更新内容
    function updateRandomText() {
        // 获取文本元素
        const textElement = document.getElementById("randomText");

        const randomIndex = Math.floor(Math.random() * textOptions.length);
        const randomText = textOptions[randomIndex];
        textElement.textContent = randomText;
        // textElement.style.animation = "text_typing 0.8s steps(30, end)";

        /*var contentWidth = textOptions[randomIndex].length;

        // Update the @keyframes with the dynamic width
        var keyframesStyle = document.styleSheets[1].cssRules[1];
        keyframesStyle.cssRules[1].style.width = `${contentWidth}px`;*/
        /*浏览器不给直接访问外部样式表*/
    }

    // 初始时先更新一次文本内容
    updateRandomText();

    // 每隔5秒自动更新一次文本内容（可以根据需要调整时间间隔）
    setInterval(function () {
        updateRandomText();
        const textElement = document.getElementById("randomText");
        textElement.classList.remove("text-auto-update","after-auto-update"); // 移除auto-update类
        void textElement.offsetWidth; // 强制重新渲染，解决动画重新启动的问题
        textElement.classList.add("text-auto-update","after-auto-update"); // 添加auto-update类
        // textElement.style.animation = "text_typing 0.8s steps(30, end)";

    }, 3500); // 6500毫秒，即6.5秒
});

// 搜索框函数
var IsSearching = false;

function searchinput() {
    event.preventDefault();

    var inputElement = document.getElementById("searchInput");
    var searchBarElement = document.querySelector(".search-bar");
    if (!IsSearching) {
        // 第一次点击，取消提交
        inputElement.disabled = false;
        searchBarElement.style.border = "2px solid #fff";
        inputElement.placeholder = "Search...";
        IsSearching = true; // 将状态改为可提交
        searchBarElement.style.width = "250px";
    } else {
        // 第二次点击，恢复可提交状态，并触发搜索函数
        // submitSearch();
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
function submitSearch() {
    // 获取用户输入的搜索关键词
    var searchKeyword = document.getElementById("searchInput").value;

    // 获取当前页面的URL
    var currentURL = window.location.href;

    // 拼接搜索关键词到URL末尾
    var newURL = currentURL + "?search=" + encodeURIComponent(searchKeyword);

    // 重定向到新的URL
    window.location.href = newURL;

    // 阻止表单默认提交行为
    return false;
}
document.addEventListener("DOMContentLoaded", function() {
    // 这里模拟从后端获取用户名
    var username = "<?php echo $username; ?>"; // PHP 传递的用户名
    document.getElementById("username").textContent = username;
});

function building(){
    alert('正在努力建设中...');
}