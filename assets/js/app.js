$(".banner_img_slider").slick({
  autoplay: true,
  autoplaySpeed: 0,
  speed: 10000,
  slidesToShow: 4,
  slidesToScroll: 1,
  arrows: false,
  cssEase: "linear",
  infinite: true,
  variableWidth: true,
  dots: false,
  responsive: [{
      breakpoint: 1024,
      settings: {
        slidesToShow: 3,
        slidesToScroll: 1,
      }
    },
    {
      breakpoint: 600,
      settings: {
        slidesToShow: 3,
        slidesToScroll: 1,
        arrows: false,
        dots: true,
      }
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 1,
        arrows: false,
        dots: true,
      }
    }
  ]
});


// Responsive Menu 

$(document).ready(function () {

  $('.open_menu').click(function () {
    $('.side_menu').addClass('show');
    $('.responsive_overly').addClass('show');
  });

  $('.close_menu').click(function () {
    $('.side_menu').removeClass('show');
    $('.responsive_overly').removeClass('show');
  });

});

var header = document.getElementById("menu_logo");
var sticky = header.offsetTop;

window.addEventListener("scroll", function () {
  if (window.pageYOffset > sticky) {
    header.classList.add("menu_sticky");
  } else {
    header.classList.remove("menu_sticky");
  }
});

// popup form js start
function openPopup() {
  const popupForm = document.querySelector(".popup_form");
  popupForm.classList.add("active")
}

function closePopup() {
  const popupForm = document.querySelector(".popup_form");
  popupForm.classList.remove("active")
}

// popup form js end