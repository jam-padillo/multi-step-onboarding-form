document.addEventListener("DOMContentLoaded", () => {

  const form = document.querySelector("#onboarding-form");

  if (!form) return;


  const steps = document.querySelectorAll(".onboarding__step");

  const nextButton = document.querySelector(
    ".onboarding__button--next"
  );

  const prevButton = document.querySelector(
    ".onboarding__button--prev"
  );

  const progressBar = document.querySelector(
    "#onboarding-progress-bar"
  );

  const message = document.querySelector(
    "#onboarding-message"
  );


  let currentStep = 1;



  function showStep(step) {

    steps.forEach(item => {

      item.classList.remove(
        "onboarding__step--active"
      );


      if (
        Number(item.dataset.step) === step
      ) {

        item.classList.add(
          "onboarding__step--active"
        );

      }

    });


    updateProgress(step);

  }




  function updateProgress(step) {

    progressBar.style.width =
      `${(step / steps.length) * 100}%`;

  }



  nextButton.addEventListener(
    "click",
    () => {

      currentStep++;

      showStep(currentStep);

    }
  );



  prevButton.addEventListener(
    "click",
    () => {

      currentStep--;

      showStep(currentStep);

    }
  );




  form.addEventListener(
    "submit",
    async (event) => {


      event.preventDefault();



      if (!form.checkValidity()) {

        form.reportValidity();

        return;

      }



      const data = new FormData(form);



      const payload = {

        name: data.get("name"),

        email: data.get("email"),

        location: data.get("location")

      };




      try {


        const response = await fetch(
          onboardingData.endpoint,
          {

            method: "POST",

            headers: {

              "Content-Type":
                "application/json",

              "X-WP-Nonce":
                onboardingData.nonce

            },


            body:
              JSON.stringify(payload)

          }
        );



        const result =
          await response.json();




        if (!response.ok) {

          throw new Error(
            result.message
          );

        }



        currentStep = 3;

        showStep(currentStep);

        prevButton.style.display = "none";

      } catch(error) {


        message.textContent =
          error.message;


        message.classList.add(
          "onboarding__message--error"
        );


      }


    }
  );



  showStep(currentStep);


});