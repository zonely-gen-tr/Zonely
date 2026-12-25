"use strict";

var KTGeneralStepperDemos = {
  init: function() {
    var basicEl = document.querySelector("#zonely_stepper_example_basic");
    if (basicEl) {
      var basicStepper = new KTStepper(basicEl);

      var nextBtn  = basicEl.querySelector('[data-zonely-stepper-action="next"]');
      var prevBtn  = basicEl.querySelector('[data-zonely-stepper-action="previous"]');

      if (nextBtn) {
        nextBtn.addEventListener("click", function() {
          basicStepper.goNext();
        });
      }
      if (prevBtn) {
        prevBtn.addEventListener("click", function() {
          basicStepper.goPrevious();
        });
      }
    }

    (function() {
      var vertEl = document.querySelector("#zonely_stepper_example_vertical");
      if (!vertEl) {
        return;
      }
      var vertStepper = new KTStepper(vertEl);

      var nextBtnV = vertEl.querySelector('[data-zonely-stepper-action="next"]');
      var prevBtnV = vertEl.querySelector('[data-zonely-stepper-action="previous"]');

      if (nextBtnV) {
        nextBtnV.addEventListener("click", function() {
          vertStepper.goNext();
        });
      }
      if (prevBtnV) {
        prevBtnV.addEventListener("click", function() {
          vertStepper.goPrevious();
        });
      }
    })();
  }
};

KTUtil.onDOMContentLoaded(function() {
  KTGeneralStepperDemos.init();
});