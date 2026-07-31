<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>404 - Page Not Found</title>
</head>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #ffffff;
        color: #333;
    }


   
.themebtn {
  padding: 12px 35px;
  background: linear-gradient(180deg, #faff0a, #ffffff1a);
  color: #fff;
  text-transform: capitalize;
  font-size: 14px;
  font-weight: 400;
  border-radius: 50px;
  position: relative;
  overflow: hidden;
  z-index: 99;
  overflow: hidden;
  text-decoration: none;
  display: inline-block;
  transition: 1s;
}

.themebtn:hover {
  color: #fff;
}

.themebtn::before {
  position: absolute;
  top: 0;
  left: -75%;
  z-index: 2;
  display: block;
  content: '';
  width: 50%;
  height: 100%;
  background: -webkit-linear-gradient(left, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, .3) 100%);
  background: linear-gradient(to right, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, .3) 100%);
  -webkit-transform: skewX(-25deg);
  transform: skewX(-25deg);
  -webkit-animation: shine .75s;
  animation: shine 2s linear infinite;
}

.themebtn::after {
  position: absolute;
}

.themebtn:hover::after {
  width: 100%;
  left: 0;
}

.themebtn:hover span {
  animation: tada 1s;
}

@-webkit-keyframes shine {
  100% {
    left: 125%;
  }
}

@keyframes shine {
  100% {
    left: 125%;
  }
}

.themebtn i {
  font-size: 18px;
  margin-left: 2px;
  transition: 500ms;
}

.themebtn:hover i {
  transform: rotate(180deg) translateX(-6px);
}

/* button style */

    .white_btn {
        position: relative;
        width: max-content;
        transform: rotate(3deg);
        opacity: 0.8;
        transition: 500ms;
    }

    .white_btn::before {
        position: absolute;
        content: '';
        width: 101%;
        height: 88%;
        background: url(../images/dots.webp);
        top: 4px;
        left: -5px;
        background-repeat: no-repeat;
        background-size: cover;
        background-position: center;
    }

    .error_page {
        position: relative;
        width: 100%;
        height: 100%;
        display: flex;
        justify-content: center;
        align-items: end;
        min-height: 100vh;
        padding-bottom: 11rem;
        overflow: hidden;
        background: #010101;
    }

    .error_img {
        position: absolute;
        top: 50%;
        left: 50%;
        width: auto;
        height: auto;
        transform: translate(-50%, -50%);
    }

    .error_img img {
        width: 100%;
        height: 100%;       
        object-fit: contain;
    }

    .themebtn:hover {
    background: transparent;
    box-shadow: 0px 0px 40px 0px #f7ff09;
    }
</style>

<body>
    <div class="error_page">
        <div class="error_img">
            <img src='assets/images/404.webp' alt=''>
        </div>
        <div class="errro_btn">
            <a href="index.php" class="themebtn">Back to Home <i class='bx bx-arrow-back bx-rotate-180'></i></a>
        </div>

    </div>
</body>

</html>