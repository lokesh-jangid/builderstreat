@include('components.header') 

@if(session('message'))
<div class="container mt-3">
  <div class="alert alert-warning alert-dismissible fade show" role="alert">
    {{ session('message') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
  </div>
@endif

     @php
    $plans = App\Models\SubscriptionPlan::where('is_active', 1)->orderBy('sort_order')->get();
@endphp
<script src="https://js.stripe.com/v3/"></script>
<style>
  /* Keep the method button static (no hover visual change) */
  #paymentModal .btn-no-hover:hover,
  #paymentModal .btn-no-hover:focus,
  #paymentModal .btn-no-hover:active {
    background-color: #198754 !important;
    border-color: #198754 !important;
    color: #ffffff !important;
    box-shadow: none !important;
  }
  /* Allow overlay on the whole dialog */
  #paymentModal .modal-content { position: relative; }
  #paymentProcessingOverlay { background: rgba(255,255,255,0.85); z-index: 10; }
  #paymentProcessingOverlay .spinner-border { width: 3rem; height: 3rem; }
</style>
<style>
  /* Make the method button appear static (no hover/focus/active visual change) */
  #paymentModal .btn-no-hover:hover,
  #paymentModal .btn-no-hover:focus,
  #paymentModal .btn-no-hover:active {
    background-color: #198754 !important; /* same as .btn-success */
    border-color: #198754 !important;
    color: #ffffff !important;
    box-shadow: none !important;
  }
</style>

 <div class="pricing-main">
    <span class="pl1 mt-5 ">PRICING</span>
    <span class="pl2 mb-3">Choose Best plan that suit your <br> business needs</span>
    <div class="container pp mb-5">
        <div class="row prow">
            @foreach($plans as $plan)
            <div class="col-sm-12 col-md-4 pcol pcol2">
                <div class="gem">
                    @if($plan->icon)
                    <i class="{{ $plan->icon }}" style="font-size: 50px; color: #6E7E1D;"></i>
                    @else
                        <img src="{{ asset('assets/frontend/images/default.png') }}" alt="Plan">
                    @endif
                </div>
                <div class="pack">
                    <span class="pack-type">{{ $plan->name }}</span>
                    <span class="pack-det">{{ $plan->description }}</span>
                </div>
                <div>
                    <span class="dollar">$</span>
                    <span class="amt">{{ $plan->price }}</span>
                    <span class="year">{{ $plan->billing_period }}</span>
                </div>
                <a class="choose-btn" href="javascript:void(0);" onclick='handlePlanChoose(@json([
                    "name" => strtolower($plan->name),
                    "price" => $plan->price,
                    "duration" => $plan->billing_period
                ]))'>Choose Plan</a>
                <div class="points">
                    @php
                        $features = is_array($plan->features) ? $plan->features : (json_decode($plan->features, true) ?? []);
                    @endphp
                    @foreach($features as $feature)
                    <span class='point-text'>
                        <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="0.0869141" y="0.341309" width="20" height="20" rx="10" fill="{{ $plan->icon_color ?? '#70C043' }}" />
                            <path
                                d="M8.52728 13.9844C8.43554 13.9844 8.34634 13.9666 8.2597 13.9309C8.17305 13.8952 8.10424 13.8417 8.05328 13.7704L5.28569 11.0181C5.15317 10.8856 5.08691 10.7174 5.08691 10.5135C5.08691 10.3096 5.15317 10.1414 5.28569 10.0089C5.41821 9.87639 5.58386 9.81013 5.78263 9.81013C5.98141 9.81013 6.15215 9.87639 6.29487 10.0089L8.52728 12.2566L13.879 6.90493C14.0217 6.77241 14.1899 6.7036 14.3836 6.69851C14.5772 6.69341 14.7403 6.76222 14.8728 6.90493C15.0156 7.04764 15.0869 7.21838 15.0869 7.41716C15.0869 7.61594 15.0156 7.78158 14.8728 7.9141L9.01658 13.7704C8.95542 13.8417 8.88151 13.8952 8.79487 13.9309C8.70822 13.9666 8.61902 13.9844 8.52728 13.9844Z"
                                fill="white" />
                        </svg> {{ is_array($feature) ? ($feature['text'] ?? '') : $feature }}
                    </span>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- stripe payment modal (Stripe only, styled like the reference) -->
<div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content border-0">
      <div class="modal-body p-0">
        <div class="row g-0">
          <!-- Left: Checkout -->
          <div class="col-lg-6 p-4">
            <div class="d-flex flex-column h-100">
              <h4 class="fw-semibold text-center mb-4">Payment Checkout</h4>

              <!-- payment methods look (only card active) -->
              <div class="d-flex gap-3 mb-4">

                <button class="btn btn-success btn-no-hover text-white flex-fill text-start py-3">
                  <i class="bi bi-credit-card me-2"></i> Credit/Debit Card
                </button>
                
              </div>

              <form id="payment-form" class="mt-2">
                <div class="mb-2 small text-muted">Choose Card</div>
                <div class="d-flex align-items-center gap-3 mb-3">
                  <img src="https://upload.wikimedia.org/wikipedia/commons/0/04/Visa.svg" alt="Visa" height="22">
                  <img src="https://upload.wikimedia.org/wikipedia/commons/a/a4/Mastercard_2019_logo.svg" alt="Mastercard" height="22">
                </div>

                <div class="row g-3">
                  <div class="col-12">
                    <label class="form-label">Card Number</label>
                    <div id="card-number-element" class="form-control"></div>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Valid Through</label>
                    <div id="card-expiry-element" class="form-control"></div>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">CVV</label>
                    <div id="card-cvc-element" class="form-control"></div>
                  </div>
                  <div class="col-12">
                    <label class="form-label">Card Holder Name</label>
                    <input id="card-holder-name" type="text" class="form-control" placeholder="Card Holder Name">
                  </div>
                </div>

                <div id="card-errors" class="text-danger small mt-2" role="alert"></div>

                <div class="d-flex justify-content-between mt-4">
                  <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                  <button id="submit-button" type="submit" class="btn btn-success px-4">Pay</button>
                </div>

                <input type="hidden" id="selectedPlanInput">
              </form>
            </div>
          </div>

          <!-- Right: Summary -->
          <div class="col-lg-6 p-4 bg-light border-start">
            <div class="d-flex flex-column h-100">
              <h4 class="fw-semibold text-center mb-4">Confirm And Pay</h4>

              <dl class="row mb-0">
                <dt class="col-6 text-muted">Category</dt>
                <dd class="col-6 text-end" id="summary-category">Buyer</dd>

                <dt class="col-6 text-muted">Subscription Plan</dt>
                <dd class="col-6 text-end" id="summary-plan">-</dd>

                <dt class="col-6 text-muted">Payment Status</dt>
                <dd class="col-6 text-end" id="summary-status">Pending</dd>

                <dt class="col-6 text-muted">Time Period</dt>
                <dd class="col-6 text-end" id="summary-period">-</dd>

                <dt class="col-6 text-muted">Amount</dt>
                <dd class="col-6 text-end" id="summary-amount">-</dd>
              </dl>

              <div class="mt-auto d-flex justify-content-between pt-4">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="confirm-button" class="btn btn-success">Confirm</button>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- processing overlay -->
      <div id="paymentProcessingOverlay" class="position-absolute top-0 start-0 w-100 h-100 d-none align-items-center justify-content-center">
        <div class="text-center">
          <div class="spinner-border text-success mb-3" role="status"></div>
          <div class="fw-semibold">Payment processing...</div>
          <div class="small text-muted">Please do not close or refresh this window</div>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    let stripe = Stripe("{{ env('STRIPE_KEY') }}");
    let elements = stripe.elements({
        fonts: [{ cssSrc: 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap' }]
    });
    const elementStyle = {
        base: {
            color: '#2b2b2b',
            fontFamily: 'Inter, system-ui, -apple-system, Segoe UI, Roboto, Arial',
            fontSize: '14px',
            '::placeholder': { color: '#a0a0a0' }
        },
        invalid: { color: '#dc3545' }
    };
    let cardNumber = elements.create('cardNumber', { style: elementStyle });
    let cardExpiry = elements.create('cardExpiry', { style: elementStyle });
    let cardCvc    = elements.create('cardCvc', { style: elementStyle });
    cardNumber.mount('#card-number-element');
    cardExpiry.mount('#card-expiry-element');
    cardCvc.mount('#card-cvc-element');

    function handlePlanChoose(planData) {
        const user = @json(Auth::user());

        if (!user) {
             Swal.fire("Login Required", "Please login to choose a plan.", "warning").then(() => {
                window.location.href = "{{ route('seller.register') }}";
            });
            return;
        }

         // If plan is FREE -> skip payment and directly create subscription
        if (Number(planData.price) === 0) {
            Swal.fire({
                title: "Are you sure?",
                text: "Do you want to activate the Free Plan?",
                // icon: "question",
                showCancelButton: true,
                confirmButtonText: "Yes, Activate",
                cancelButtonText: "Cancel",
                confirmButtonColor: "#6E7E1D",
                cancelButtonColor: "#6c757d"
            }).then((result) => {
                if (result.isConfirmed) {
                    createFreeSubscription(planData);
                }
            });
            return;
        }

        // if (user.role !== 2) {
        //     Swal.fire("Not Allowed", "Only Seller can select a plan.", "error");
        //     return;
        // }

        openPaymentModal(planData);
    }

      // Free Plan Start

        function createFreeSubscription(planDetails) {
        setProcessing(true); // optional overlay reuse

        fetch("{{ route('subscription.free') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
            },
            body: JSON.stringify({
                plan_name: planDetails.name,
                plan_price: planDetails.price,
                plan_duration: planDetails.duration
            })
        })
        .then(response => response.json())
        .then(data => {
            setProcessing(false);
            if (data.status === "success") {
                Swal.fire("Success", "Free plan activated successfully!", "success").then(() => {
                    location.reload();
                });
            } else {
                Swal.fire("Error", data.message || "Failed to activate free plan", "error");
            }
        })
        .catch(() => {
            setProcessing(false);
            Swal.fire("Error", "Something went wrong!", "error");
        });
    }

    // Free Plan end

    function openPaymentModal(planDetails) {
        document.getElementById("selectedPlanInput").value = JSON.stringify(planDetails);
        // Fill summary panel
        document.getElementById('summary-plan').textContent = `${planDetails.name.toUpperCase()}`;
        document.getElementById('summary-period').textContent = `${String(planDetails.duration || '').toUpperCase()}`;
        document.getElementById('summary-amount').textContent = `$${Number(planDetails.price || 0).toFixed(2)}`;
        const modal = new bootstrap.Modal(document.getElementById("paymentModal"));
        modal.show();
    }

    const form = document.getElementById('payment-form');
    const overlay = document.getElementById('paymentProcessingOverlay');
    const submitBtn = document.getElementById('submit-button');
    const confirmBtn = document.getElementById('confirm-button');

    function setProcessing(isProcessing) {
        if (isProcessing) {
            overlay.classList.remove('d-none');
            overlay.classList.add('d-flex');
        } else {
            overlay.classList.remove('d-flex');
            overlay.classList.add('d-none');
        }
        submitBtn.disabled = isProcessing;
        confirmBtn.disabled = isProcessing;
    }
    form.addEventListener('submit', function (event) {
        event.preventDefault();
        const cardHolderName = document.getElementById('card-holder-name').value || undefined;
        setProcessing(true);
        stripe.createToken(cardNumber, { name: cardHolderName }).then(function (result) {
            if (result.error) {
                document.getElementById('card-errors').textContent = result.error.message;
                setProcessing(false);
            } else {
                document.getElementById('card-errors').textContent = '';
                submitPayment(result.token);
            }
        });
    });

    // allow summary confirm button to submit the same form
    document.getElementById('confirm-button').addEventListener('click', function () {
        form.dispatchEvent(new Event('submit'));
    });

    function submitPayment(token) {
        const selectedPlan = JSON.parse(document.getElementById("selectedPlanInput").value);

        fetch("{{ route('stripe.charge') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
            },
            body: JSON.stringify({
                stripeToken: token.id,
                plan_name: selectedPlan.name,
                plan_price: selectedPlan.price,
                plan_duration: selectedPlan.duration
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === "success") {
                Swal.fire("Success", "Payment successful!", "success").then(() => {
                    location.reload();
                });
            } else {
                 Swal.fire("Error", data.message || "Payment failed!", "error");
                 setProcessing(false);
            }
        });
    }
</script>




 @include('components.footer')