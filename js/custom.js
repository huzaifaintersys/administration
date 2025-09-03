$(document).ready(function () {
  // Focus and Blur Handler
  $('.an-flight-input-wrapper > input').on('focus blur', function (e) {
    $(this).closest('.an-flight-item').toggleClass('active', e.type === 'focus');
  });
$('.an-has-sub-menu>a').click(function (){
  $(this).closest('.an-has-sub-menu').siblings('.an-has-sub-menu').removeClass('active')
  $(this).closest('.an-has-sub-menu').siblings('.an-has-sub-menu').find('.an-sub-menu').slideUp()
  $(this).closest('.an-has-sub-menu').toggleClass('active')
  $(this).closest('.an-has-sub-menu').find('.an-sub-menu').slideToggle()
})
$('.has-inner-sub-menu>a').click(function (){
   $(this).closest('.has-inner-sub-menu').siblings('.has-inner-sub-menu').removeClass('active')
  $(this).closest('.has-inner-sub-menu').toggleClass('active')
})
$(document).ready(function() {
  var currentPage = window.location.pathname.split("/").pop(); 

  $('.an-sub-menu a').each(function() {
    var linkPage = $(this).attr('href').split("/").pop(); 
    if (linkPage === currentPage) {
      $(this).addClass('active');
      $(this).closest('.an-has-sub-menu').addClass('active');
      $(this).closest('.has-inner-sub-menu').addClass('active');
       $(this).closest('.an-sub-menu').slideDown()
    }
  });
});
$('.disable-input-checkbox').on('click', function() {
    var selector = $(this).data('disablecheck');
    if ($(this).is(':checked')) {
        $(this).closest('.checkbox-disabled-box').removeClass('disabled')
        $('[data-disable="'+selector+'"]').removeAttr('disabled');
    } else {
        $(this).closest('.checkbox-disabled-box').addClass('disabled')
        $('[data-disable="'+selector+'"]').attr('disabled', 'disabled');
    }
});
$('.select2').select2()
  // Common Dropdown Item Handler
  function bindDropdownHandler(containerId) {
    $(`${containerId} .an-flight-search-dropdown-item`).on('click', function () {
      const city = $(this).data('city');
      const airport = $(this).data('airport');
      const value = $(this).data('value');

      const wrapper = $(`${containerId} .an-flight-input-wrapper`);
      wrapper.find('h4').text(city);
      wrapper.find('p').text(airport);
      wrapper.find('input').val(value);
    });
  }

  bindDropdownHandler('#flightFrom');
  bindDropdownHandler('#flightTo');

  // Flight Type Toggle
  $('input[name="routeType"]').on('change', function () {
    $('.re-date').toggle($(this).val() !== '1' && $(this).val() !== '2');
  });
  $('input[name="routeType"]').on('change', function () {
    $('.an-add-flight').toggle($(this).val() == '2');
    $('.an-multiflight-wrapper').toggle($(this).val() == '2');
  });
  $(document).ready(function () {
    let maxItems = 5;
    let flightCounter = 2;
    // Clone source
    function getFlightTemplate(id) {
      return `
        <div class="an-search-form multi-flight">
           
                        <button type="button" class="an-flight-switch-btn">
                            <svg width="15" height="15" viewBox="0 0 15 15" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M5.20111 14.1917L1.40641 10.397" stroke="white" stroke-width="1.5"
                                    stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M5.20111 1.33447L5.20111 14.1916" stroke="white" stroke-width="1.5"
                                    stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M9.74479 1.33447L13.5395 5.12921" stroke="white" stroke-width="1.5"
                                    stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M9.74481 14.1916L9.74481 1.33447" stroke="white" stroke-width="1.5"
                                    stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                        <div class="an-flight-from an-flight-item" id="flightFrom${id}">
                            <label>
                               <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_896_2114)">
                                    <path d="M2.49653 19.8213H21.4702V21.8185C14.0605 21.8185 9.9062 21.8185 2.49653 21.8185V19.8213ZM22.0394 10.4693C21.8247 9.67041 21.0058 9.19606 20.2069 9.41077L14.8993 10.8338L8.00887 4.40771L6.08155 4.92699L10.2158 12.092L5.2527 13.4202L3.29043 11.8773L1.84244 12.2668L3.65991 15.4174L4.42385 16.7406L6.02663 16.3112L11.3343 14.8882L15.6732 13.7248L20.9809 12.3018C21.7797 12.087 22.2541 11.2682 22.0394 10.4693Z" fill="#8E8E93"></path>
                                </g>
                                <defs>
                                    <clipPath id="clip0_896_2114">
                                        <rect width="23.9667" height="23.9667" fill="#8E8E93" transform="translate(0 0.847656)"></rect>
                                    </clipPath>
                                </defs>
                            </svg>

                                From
                            </label>
                            <div class="an-flight-input-wrapper">
                                <h4>Karachi, Pakistan</h4>
                                <p>Jinnah International Airport</p>
                                <input type="text" name="origin">
                            </div>
                            <div class="an-flight-search-dropdown">
                                <div class="an-flight-search-dropdown-item" data-value="Islamabad (ISB)"
                                    data-city="Islamabad, Pakistan" data-airport="Benazir Bhutto International Airport">
                                    <div>
                                        <h5>Islamabad, Pakistan</h5>
                                        <p>Benazir Bhutto International Airport</p>
                                    </div>
                                    <div class="tag">ISB</div>
                                </div>
                                <div class="an-flight-search-dropdown-item" data-value="Lahore (LHE)"
                                    data-city="Lahore, Pakistan" data-airport="Bacha Khan International Airport">
                                    <div>
                                        <h5>Lahore, Pakistan</h5>
                                        <p>Bacha Khan International Airport</p>
                                    </div>
                                    <div class="tag">LHE</div>
                                </div>
                                <div class="an-flight-search-dropdown-item" data-value="Doha (DIA)"
                                    data-city="Doha, Qatar" data-airport="Manohar International Airport">
                                    <div>
                                        <h5>Doha, Qatar</h5>
                                        <p>Manohar International Airport</p>
                                    </div>
                                    <div class="tag">DIA</div>
                                </div>
                                <div class="an-flight-search-dropdown-item" data-value="Turkistan (HSA)"
                                    data-city="Turkistan, Kazakhstan"
                                    data-airport="Hazrat Sultan International Airport">
                                    <div>
                                        <h5>Turkistan, Kazakhstan</h5>
                                        <p>Hazrat Sultan International Airport</p>
                                    </div>
                                    <div class="tag">HSA</div>
                                </div>

                            </div>
                        </div>
                        <div class="an-flight-to an-flight-item" id="flightTo${id}">
                            <label>
                                <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M2.96259 19.8211H21.9362V21.8184H2.96259V19.8211ZM10.1376 14.0991L14.4766 15.2625L19.7842 16.6855C20.5831 16.9002 21.402 16.4259 21.6167 15.627C21.8314 14.8281 21.357 14.0092 20.5581 13.7945L15.2505 12.3715L12.4993 3.36401L10.567 2.84473V11.1132L5.60891 9.78509L4.6802 7.46831L3.23221 7.07885V12.2467L4.83498 12.6761L10.1376 14.0991Z" fill="#8E8E93"></path>
                            </svg>
                                To
                            </label>
                            <div class="an-flight-input-wrapper">
                                <h4>Dubai, United Arab Emirates</h4>
                                <p>Dubai International Airport</p>
                                <input type="text" name="destination">
                            </div>
                            <div class="an-flight-search-dropdown">
                                <div class="an-flight-search-dropdown-item" data-value="Islamabad (ISB)"
                                    data-city="Islamabad, Pakistan" data-airport="Benazir Bhutto International Airport">
                                    <div>
                                        <h5>Islamabad, Pakistan</h5>
                                        <p>Benazir Bhutto International Airport</p>
                                    </div>
                                    <div class="tag">ISB</div>
                                </div>
                                <div class="an-flight-search-dropdown-item" data-value="Lahore (LHE)"
                                    data-city="Lahore, Pakistan" data-airport="Bacha Khan International Airport">
                                    <div>
                                        <h5>Lahore, Pakistan</h5>
                                        <p>Bacha Khan International Airport</p>
                                    </div>
                                    <div class="tag">LHE</div>
                                </div>
                                <div class="an-flight-search-dropdown-item" data-value="Doha (DIA)"
                                    data-city="Doha, Qatar" data-airport="Manohar International Airport">
                                    <div>
                                        <h5>Doha, Qatar</h5>
                                        <p>Manohar International Airport</p>
                                    </div>
                                    <div class="tag">DIA</div>
                                </div>
                                <div class="an-flight-search-dropdown-item" data-value="Turkistan (HSA)"
                                    data-city="Turkistan, Kazakhstan"
                                    data-airport="Hazrat Sultan International Airport">
                                    <div>
                                        <h5>Turkistan, Kazakhstan</h5>
                                        <p>Hazrat Sultan International Airport</p>
                                    </div>
                                    <div class="tag">HSA</div>
                                </div>

                            </div>
                        </div>
                        <div class="an-flight-date">
                            <div class="de-date an-flight-item">
                                <label>
                                   <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9.90755 5.79285V4.49345C9.90755 4.13828 9.61302 3.84375 9.25785 3.84375C8.90268 3.84375 8.60815 4.13828 8.60815 4.49345V5.84483C8.82472 5.81884 9.02396 5.79285 9.25785 5.79285H9.90755Z" fill="#8E8E93"></path>
                                    <path d="M16.8377 5.84483V4.49345C16.8377 4.13828 16.5431 3.84375 16.188 3.84375C15.8328 3.84375 15.5383 4.13828 15.5383 4.49345V5.79285H16.188C16.4219 5.79285 16.6211 5.81884 16.8377 5.84483Z" fill="#8E8E93"></path>
                                    <path d="M16.8377 5.84494V7.09237C16.8377 7.44754 16.5432 7.74207 16.188 7.74207C15.8328 7.74207 15.5383 7.44754 15.5383 7.09237V5.79297H9.90755V7.09237C9.90755 7.44754 9.61302 7.74207 9.25785 7.74207C8.90268 7.74207 8.60815 7.44754 8.60815 7.09237V5.84494C6.05266 6.07884 4.92651 7.72474 4.92651 10.1243V17.4876C4.92651 20.0864 6.22591 21.8189 9.25785 21.8189H16.188C19.2199 21.8189 20.5193 20.0864 20.5193 17.4876V10.1243C20.5193 7.72474 19.3932 6.07884 16.8377 5.84494ZM12.7229 17.271H9.25785C8.90268 17.271 8.60815 16.9765 8.60815 16.6213C8.60815 16.2661 8.90268 15.9716 9.25785 15.9716H12.7229C13.0781 15.9716 13.3726 16.2661 13.3726 16.6213C13.3726 16.9765 13.0781 17.271 12.7229 17.271ZM16.188 12.9397H9.25785C8.90268 12.9397 8.60815 12.6451 8.60815 12.29C8.60815 11.9348 8.90268 11.6403 9.25785 11.6403H16.188C16.5432 11.6403 16.8377 11.9348 16.8377 12.29C16.8377 12.6451 16.5432 12.9397 16.188 12.9397Z" fill="#8E8E93"></path>
                                </svg>
                                    Departure Date
                                </label>
                                <div class="an-flight-input-wrapper">
                                    <h4>Fri, 12 April</h4>
                                    <p>2025</p>
                                    <input type="text" class="datepicker" name="departureDate" readonly>
                                </div>
                            </div>
                        </div>
                          <button type="button" class="delete-flight" ><svg width="34" height="34" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M12.7578 12.7279L21.2431 21.2132" stroke="#2C2C2E" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M12.7569 21.2132L21.2422 12.7279" stroke="#2C2C2E" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
</button>
                    
          
          
        </div>
    `;
    }
    $('.an-add-flight').on('click', function () {
      const wrapper = $('.an-multiflight-wrapper');
      const count = wrapper.find('.multi-flight').length;

      if (count < maxItems) {
        const newTemplate = getFlightTemplate(flightCounter);
        wrapper.append(newTemplate);

        // Initialize datepicker
        const $newDatepicker = wrapper.find('.multi-flight').last().find('.datepicker');

        // Initialize datepicker only on new element
        $newDatepicker.datepicker({
          minDate: 0,
          showOptions: { direction: "down" },
          dateFormat: "yy-mm-dd",
          beforeShow: function (input, inst) {
            const offset = $(input).offset();
            const height = $(input).outerHeight();
            setTimeout(() => {
              inst.dpDiv.css({ top: offset.top + height });
            }, 0);
          },
          onSelect: function (dateText) {
            const selectedDate = new Date(dateText);
            const formattedDate = selectedDate.toLocaleDateString('en-GB', {
              weekday: 'short', month: 'long', day: 'numeric'
            });
            const year = selectedDate.getFullYear();

            const wrapper = $(this).closest('.an-flight-input-wrapper');
            wrapper.find('h4').text(formattedDate);
            wrapper.find('p').text(year);
          }
        });

        // Input focus styles
        $('.an-flight-input-wrapper > input').on('focus blur', function (e) {
          $(this).closest('.an-flight-item').toggleClass('active', e.type === 'focus');
        });

        // Bind dropdowns using new ID
        bindDropdownHandler(`#flightFrom${flightCounter}`);
        bindDropdownHandler(`#flightTo${flightCounter}`);

        flightCounter++;
      } else {
        alert('Maximum 6 flights allowed.');
      }
    });

    // Delete handler using event delegation
    $('.an-multiflight-wrapper').on('click', '.delete-flight', function () {
      $(this).closest('.multi-flight').remove();
    });
  });
  // Date Picker Initialization
  $('.datepicker').datepicker({
    minDate: 0,
    showOptions: { direction: "down" },
    dateFormat: "yy-mm-dd",
    beforeShow: function (input, inst) {
      const offset = $(input).offset();
      const height = $(input).outerHeight();
      setTimeout(() => {
        inst.dpDiv.css({ top: offset.top + height });
      }, 0);
    },
    onSelect: function (dateText) {
      const selectedDate = new Date(dateText);
      const formattedDate = selectedDate.toLocaleDateString('en-GB', {
        weekday: 'short', month: 'long', day: 'numeric'
      });
      const year = selectedDate.getFullYear();

      const wrapper = $(this).closest('.an-flight-input-wrapper');
      wrapper.find('h4').text(formattedDate);
      wrapper.find('p').text(year);
    }
  });

  // Seat Counter
  $('.an-seat-counter').each(function () {
    const $counter = $(this);
    const $input = $counter.find('input');
    const minVal = parseInt($input.attr('min')) || 0;

    $counter.on('click', '.an-plus, .an-minus', function () {
      let currentVal = parseInt($input.val()) || 0;
      if ($(this).hasClass('an-plus')) {
        $input.val(currentVal + 1);
      } else if (currentVal > minVal) {
        $input.val(currentVal - 1);
      }
      updatePassengerTotal($(this).closest('.an-flight-pessenger'));
    });
  });

  // Toggle Passenger Box
  $('.an-flight-pessenger').on('click', function (e) {
    e.stopPropagation();
    $('.an-flight-pessenger').removeClass('active');
    $(this).addClass('active');
  });
    // Handle plus button
    $(".an-seat-counter-room .an-plus").click(function () {
        let $input = $(this).siblings("input");
        let currentVal = parseInt($input.val()) || 0;
        $input.val(currentVal + 1);

        // Update Room count display
        updateRoomDisplay($(this));
    });

    // Handle minus button
    $(".an-seat-counter-room .an-minus").click(function () {
        let $input = $(this).siblings("input");
        let currentVal = parseInt($input.val()) || 0;
        if (currentVal > 1) {
            $input.val(currentVal - 1);
            updateRoomDisplay($(this));
        }
    });

    // Function to update the <p>1 Room</p> text
    function updateRoomDisplay($button) {
        let roomCount = parseInt($button.closest(".an-seat-counter-room").find("input").val()) || 0;
        let $wrapper = $button.closest(".an-flight-pessenger");
        $wrapper.find(".an-flight-input-wrapper p").text(roomCount + (roomCount > 1 ? " Rooms" : " Room"));
    }

    // Optional: Set default to 1 if it's 0
    $(".an-seat-counter-room input").each(function () {
        if (parseInt($(this).val()) < 1) {
            $(this).val(1);
        }
    });
  $(document).on('click', function () {
    $('.an-flight-pessenger').removeClass('active');
  });

  // Cabin Class Change
  $('input[name="cabinClass"]').on('change', function () {
    const selectedValue = $(this).val();
    $(this).closest('.an-flight-pessenger').find('.an-flight-input-wrapper p').text(selectedValue);
  });

  // Update Total Passengers
  function updatePassengerTotal(container) {
    let total = 0;
    container.find('.an-seat-counter input').each(function () {
      const val = parseInt($(this).val(), 10);
      total += isNaN(val) ? 0 : val;
    });
    container.find('.an-flight-input-wrapper h4 span').text(total);
  }
});

$('.an-explore-world-slider').slick({
  infinite: true,
  slidesToShow: 5,
  slidesToScroll: 1,
  dots: false,
  prevArrow: "<button type='button' class='slick-prev pull-left'><img src='img/arrow.svg' /></button>",
  nextArrow: "<button type='button' class='slick-next pull-right'><img src='img/arrow.svg' /></button>",
  responsive: [
    {
      breakpoint: 1366,
      settings: {
        slidesToShow: 4,
        slidesToScroll: 1
      }
    },
    {
      breakpoint: 1199,
      settings: {
        slidesToShow: 4,
        slidesToScroll: 1,

      }
    },
    {
      breakpoint: 991,
      settings: {
        slidesToShow: 3,
        slidesToScroll: 1,

      }
    },
    {
      breakpoint: 767,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 1,
        arrows: false,
        dots: true,

      }
    },
    {
      breakpoint: 575,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1,
        centerMode: true,
        centerPadding: '20px',
        arrows: false,
        dots: true,
      }
    }
  ]
});
$('.an-testimonial-slider').slick({
  infinite: true,
  slidesToShow: 3,
  slidesToScroll: 1,
  dots: false,
  prevArrow: "<button type='button' class='slick-prev pull-left'><img src='img/arrow.svg' /></button>",
  nextArrow: "<button type='button' class='slick-next pull-right'><img src='img/arrow.svg' /></button>"
});
setTimeout(() => {
  $('.an-loader').fadeOut('slow')
}, 100);



const rangeInput = document.querySelectorAll(".range-input input"),
  priceInput = document.querySelectorAll(".price-input input"),
  range = document.querySelector(".slider .progress");
let priceGap = 1000;

priceInput.forEach((input) => {
  input.addEventListener("input", (e) => {
    let minPrice = parseInt(priceInput[0].value),
      maxPrice = parseInt(priceInput[1].value);

    if (maxPrice - minPrice >= priceGap && maxPrice <= rangeInput[1].max) {
      if (e.target.className === "input-min") {
        rangeInput[0].value = minPrice;
        range.style.left = (minPrice / rangeInput[0].max) * 100 + "%";
      } else {
        rangeInput[1].value = maxPrice;
        range.style.right = 100 - (maxPrice / rangeInput[1].max) * 100 + "%";
      }
    }
  });
});

rangeInput.forEach((input) => {
  input.addEventListener("input", (e) => {
    let minVal = parseInt(rangeInput[0].value),
      maxVal = parseInt(rangeInput[1].value);

    if (maxVal - minVal < priceGap) {
      if (e.target.className === "range-min") {
        rangeInput[0].value = maxVal - priceGap;
      } else {
        rangeInput[1].value = minVal + priceGap;
      }
    } else {
      priceInput[0].value = minVal;
      priceInput[1].value = maxVal;
      range.style.left = (minVal / rangeInput[0].max) * 100 + "%";
      range.style.right = 100 - (maxVal / rangeInput[1].max) * 100 + "%";
    }
  });
});
$('.an-select-flight').click(function () {
  $(this).parents('.an-search-result-item').toggleClass('active')
  $(this).parents('.an-search-result-item').siblings('.an-search-result-item').removeClass('active')
  $(this).parents('.an-search-result-item').find('.bottom').slideToggle()
  $(this).parents('.an-search-result-item').siblings('.an-search-result-item').find('.bottom').slideUp()
})
$('.flight-package-check').on('change', function () {
  if ($(this).is(':checked')) {
    var parentItem = $(this).closest('.an-flight-packages-item');
    parentItem.addClass('active');
    parentItem.siblings('.an-flight-packages-item').removeClass('active');
  } else {
    $(this).closest('.an-flight-packages-item').removeClass('active')
  }
});

$('.info-collapse-head').click(function () {
  $(this).parents('.an-flight-info-collapse').toggleClass('active')
  $(this).parents('.an-flight-info-collapse').find('.info-collapse-body').slideToggle()
})

$('.bookNow-btn').click(function () {
  $('body').addClass('open-flight-bar')
})
$('.close-btn, .an-flight-side-bar-ovarlay').click(function () {
  $('body').removeClass('open-flight-bar')
})

$('.an-input-wrap input, .an-input-wrap textarea').on('focus', function () {
  // $(this).closest('.an-input-wrap').removeClass('error');
  $(this).closest('.an-input-wrap').addClass('active');
});

// On blur, check if the input is empty
$('.an-input-wrap input, .an-input-wrap textarea').on('blur', function () {
  const $wrap = $(this).closest('.an-input-wrap');
  if ($(this).val().trim() === '') {
    $wrap.removeClass('active');
  } else {
    $wrap.addClass('active');
  }
});
$('.an-f-baggage-slider').slick({
  infinite: true,
  slidesToShow: 2,
  slidesToScroll: 1,
  prevArrow: '<button type="button" class="slick-prev pull-left"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" stroke="#2C2C2E" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.7402 15.53L14.2602 12L10.7402 8.46997" stroke="#2C2C2E" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></button>',
  nextArrow: '<button type="button" class="slick-next pull-right"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" stroke="#2C2C2E" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.7402 15.53L14.2602 12L10.7402 8.46997" stroke="#2C2C2E" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></button>',
   responsive: [
    {
      breakpoint: 1024,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 3,
        infinite: true,
      }
    },
    {
      breakpoint: 575,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1
      }
    }
  ]
});
$('.an-customer-story-slider').slick({
  infinite: true,
  slidesToShow: 4,
  slidesToScroll: 1,
  dots: false,
  arrows: false,
  autoplay: true,
  autoplaySpeed: 0,
  speed: 8000,
  pauseOnHover: true,
  cssEase: 'linear'
});
$('.an-menu-toggle-btn').click(function () {
  $('body').addClass('sideMenu-active');
})
$('.an-side-menu-close, .an-side-menu-wrapper-ovarlay').click(function () {
  $('body').removeClass('sideMenu-active');
})
$(".personalDetailForm, .persondetailform").validate({
  highlight: function (element) {
    $(element).closest('.an-input-wrap').addClass('error');
  },
  unhighlight: function (element) {
    $(element).closest('.an-input-wrap').removeClass('error');
  },
  errorPlacement: function (error, element) {
    return true;
  }
});
if (document.getElementById('timer')) {
  document.getElementById('timer').innerHTML = 02 + ":" + 00;
  startTimer();
}
function startTimer() {
  var presentTime = document.getElementById('timer').innerHTML;
  var timeArray = presentTime.split(/[:]+/);
  var m = timeArray[0];
  var s = checkSecond((timeArray[1] - 1));
  if (s == 59) { m = m - 1 }
  if (m < 0) {
    return
  }
  document.getElementById('timer').innerHTML =
    m + ":" + s;
  setTimeout(startTimer, 1000);

}

function checkSecond(sec) {
  if (sec < 10 && sec >= 0) { sec = "0" + sec }; // add zero in front of numbers < 10
  if (sec < 0) { sec = "59" };
  return sec;
}
$('.an-personal-detail-head').click(function () {
  var getSlider = $(this).parents('.an-personal-detail-item').find('.an-f-baggage-slider')
  getSlider.slick("slickGoTo", 0)
  $(this).parents('.an-personal-detail-item').toggleClass('active')
  $(this).parents('.an-personal-detail-item').find('.an-personal-detail-body').slideToggle()
})

const disableAfter = tab => {
  let n = tab.nextElementSibling;
  while (n) {
    if (n.classList.contains('an-tabs-navitem')) n.classList.add('disabled');
    n = n.nextElementSibling;
  }
};

const activateStep = id => {
  document.querySelectorAll('.an-booking-form-item, .an-tabs-navitem').forEach(el => el.classList.remove('active'));
  const tab = document.querySelector(`.an-tabs-navitem[data-id="${id}"]`);
  if (!tab || tab.classList.contains('disabled')) return;
  tab.classList.add('active');
  document.querySelector(`.an-booking-form-item[data-id="${id}"]`)?.classList.add('active');
  disableAfter(tab);
};

document.querySelectorAll('.an-flight-bokking-next-btn').forEach(btn => btn.onclick = () => {
  const step = btn.closest('.an-booking-form-item');
  if (!step) return;
  const id = step.dataset.id;
  const tab = document.querySelector(`.an-tabs-navitem[data-id="${id}"]`);
  if (!tab) return;
  tab.classList.replace('active', 'complete');
  step.classList.remove('active');
  const next = tab.nextElementSibling;
  if (next?.classList.contains('an-tabs-navitem')) {
    next.classList.remove('disabled');
    next.classList.add('active');
    document.querySelector(`.an-booking-form-item[data-id="${next.dataset.id}"]`)?.classList.add('active');
  }
});

document.querySelectorAll('.an-flight-bokking-back-btn').forEach(btn => btn.onclick = () => {
  const step = btn.closest('.an-booking-form-item');
  if (!step) return;
  const id = step.dataset.id;
  const tab = document.querySelector(`.an-tabs-navitem[data-id="${id}"]`);
  if (!tab) return;
  tab.classList.remove('active', 'complete');
  step.classList.remove('active');
  const prev = tab.previousElementSibling;
  if (prev?.classList.contains('an-tabs-navitem')) {
    prev.classList.remove('disabled');
    prev.classList.add('active');
    document.querySelector(`.an-booking-form-item[data-id="${prev.dataset.id}"]`)?.classList.add('active');
    disableAfter(prev);
  }
});

document.querySelectorAll('.an-tabs-navitem').forEach(tab => tab.onclick = () => {
  if (tab.classList.contains('disabled')) return;
  activateStep(tab.dataset.id);
});




let bookingtable = new DataTable('#datatable1', {
  pageLength: 7,
  initComplete: function () {
    var $searchInput = $('.dt-container .dt-search input');
    $searchInput.attr('placeholder', 'Search here...');
  }
});
$(document).ready(function () {
  var table = $('#bookingTable').DataTable({
    lengthChange: false,
    columnDefs: [
    { orderable: false, targets: 0 }  // Disable sorting on first column
  ]
  });
   var table2 = $('#bookingTable1').DataTable({
    lengthChange: false,
    columnDefs: [
    { orderable: false, targets: 0 }  // Disable sorting on first column
  ]
  });
  var table1 = $('#userSelectionModal table').DataTable({
    lengthChange: false,
    columnDefs: [
    { orderable: false, targets: 0 }  
  ]
  });
  $('#customSearch').on('keyup', function () {
    console.log('search working')
    table.search(this.value).draw();
  });
  $('#statusfilter').on('change', function () {
    let val = $(this).val();
    //table.column(6).search(val, true, false).draw();
    table.search(val).draw();
  });
  function toggleDeleteButton() {
  if ($('.row-checkbox:checked').length > 0) {
    $('#deleteSelected').addClass('show');
  } else {
    $('#deleteSelected').removeClass('show');
  }
}
$('#selectAll').on('click', function () {
  $('.row-checkbox').prop('checked', this.checked);
  toggleDeleteButton();
});

$('#deleteSelected').on('click', function () {
  $('.row-checkbox:checked').each(function () {
    table.row($(this).closest('tr')).remove().draw();
  });
});
$(document).on('change', '.row-checkbox', function () {
  toggleDeleteButton();
});
})

$(document).on('click', function (e) {
  const $target = $(e.target);
  if ($target.closest('.an-search-filter-btn').length) {
    $('body').toggleClass('searchfilter-active');
  } else if (!$target.closest('.an-search-filter-wrapper').length) {
    $('body').removeClass('searchfilter-active');
  }
});
$(document).ready(function () {
  $('.an-has-submenu .menu-item').on('click', function (e) {
    $('.an-has-submenu').removeClass('active')
    e.stopPropagation();
    $(this).closest('.an-has-submenu').toggleClass('active');
  });
  // $('.an-has-submenu').on('click', function (e) {
  //     e.stopPropagation(); 
  // });
  $(document).on('click', function () {
    $('.an-has-submenu').removeClass('active');
  });
});
$(document).on('click', '.eye', function (e) {
  e.preventDefault(); // prevent default button behavior
  const $input = $(this).closest('.an-input-wrap').find('input');
  const type = $input.attr('type') === 'password' ? 'text' : 'password';
  $(this).closest('.an-input-wrap').toggleClass('visible')
  $input.attr('type', type);
});
$('.an-hotel-image-slider').slick({
  infinite: true,
  slidesToShow: 1,
  slidesToScroll: 1,
  fade: true,
  dots: false,
  prevArrow: '<button type="button" class="slick-prev pull-left"><svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M24 44C35.0457 44 44 35.0457 44 24C44 12.9543 35.0457 4 24 4C12.9543 4 4 12.9543 4 24C4 35.0457 12.9543 44 24 44Z" fill="white" fill-opacity="0.75"/><path d="M26.52 31.0604L19.48 24.0004L26.52 16.9404" stroke="#FA5457" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></button>',
  nextArrow: '<button type="button" class="slick-next pull-right"><svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M24 44C35.0457 44 44 35.0457 44 24C44 12.9543 35.0457 4 24 4C12.9543 4 4 12.9543 4 24C4 35.0457 12.9543 44 24 44Z" fill="white" fill-opacity="0.75"/><path d="M26.52 31.0604L19.48 24.0004L26.52 16.9404" stroke="#FA5457" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></button>'
});