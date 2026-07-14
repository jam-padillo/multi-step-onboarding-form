<?php
/**
 * Template Name: Multi Location Onboarding
 */

get_header();

?>

<main class="onboarding">

	<section class="onboarding__section">

		<div class="onboarding__container">

			<div class="onboarding__card">

				<div class="onboarding__card-body">

					<header class="onboarding__header">

						<h1 class="onboarding__title">
							<?php the_title(); ?>
						</h1>

						<p class="onboarding__description">
							Complete the onboarding process to register your business location.
						</p>

					</header>


					<div class="onboarding__progress">

						<div
							id="onboarding-progress-bar"
							class="onboarding__progress-bar">
						</div>

					</div>



					<form
						id="onboarding-form"
						class="onboarding__form"
						novalidate>


						<?php wp_nonce_field(
							'onboarding_nonce',
							'onboarding_nonce'
						); ?>


						<!-- STEP 1 -->

						<div
							class="onboarding__step onboarding__step--active"
							data-step="1">


							<h2 class="onboarding__step-title">
								Welcome to Your Business Onboarding
							</h2>


							<p class="onboarding__description">

								We're excited to help you get started.
								This quick onboarding process will collect
								the information needed to set up your business profile.

							</p>



							<h3 class="onboarding__subtitle">
								What You'll Complete
							</h3>



							<ul class="onboarding__benefits">


								<li>

									<strong>
										Business Information
									</strong>

									<span>
										Provide your contact details and business location.
									</span>

								</li>


								<li>

									<strong>
										Confirmation
									</strong>

									<span>
										Submit your details and receive confirmation.
									</span>

								</li>


							</ul>



							<div class="onboarding__note">

								<strong>
									Estimated completion time:
								</strong>

								2-3 minutes.

							</div>



							<button
								type="button"
								class="onboarding__button onboarding__button--primary onboarding__button--next">

								Get Started

							</button>


						</div>


						<!-- STEP 2 -->

						<div
							class="onboarding__step"
							data-step="2">



							<h2 class="onboarding__step-title">
								Business Information
							</h2>



							<div class="onboarding__field">

								<label class="onboarding__label">
									Name
								</label>


								<input
									type="text"
									name="name"
									class="onboarding__input"
									required>

							</div>




							<div class="onboarding__field">

								<label class="onboarding__label">
									Email
								</label>


								<input
									type="email"
									name="email"
									class="onboarding__input"
									required>

							</div>




							<div class="onboarding__field">

								<label class="onboarding__label">
									Location
								</label>


								<select
									name="location"
									class="onboarding__select"
									required>


									<option value="">
										Select Location
									</option>


									<option value="new-york">
										New York
									</option>


									<option value="london">
										London
									</option>


									<option value="manila">
										Manila
									</option>


								</select>


							</div>




							<div
								id="onboarding-message"
								class="onboarding__message">
							</div>




							<div class="onboarding__actions">


								<button
									type="button"
									class="onboarding__button onboarding__button--secondary onboarding__button--prev">

									Back

								</button>



								<button
									type="submit"
									class="onboarding__button onboarding__button--success">

									Submit

								</button>


							</div>


						</div>





						<!-- STEP 3 -->


						<div
							class="onboarding__step"
							data-step="3">


							<div class="onboarding__success">


								<div class="onboarding__success-icon">
									✓
								</div>



								<h2 class="onboarding__success-title">

									Thank You!

								</h2>



								<p class="onboarding__success-description">

									Your business onboarding has been successfully submitted.
									Our team will review your information and contact you shortly.

								</p>



								<div class="onboarding__summary">


									<h3>
										What Happens Next?
									</h3>


									<ul>

										<li>
											We review your submission.
										</li>

										<li>
											We verify your business details.
										</li>

										<li>
											We contact you with next steps.
										</li>

									</ul>


								</div>


							</div>


						</div>


					</form>


				</div>

			</div>

		</div>

	</section>

</main>


<?php get_footer(); ?>