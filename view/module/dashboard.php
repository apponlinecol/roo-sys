<div class="page">
  <div class="alert bg-color text-white p-1 mb-1 shadow-sm">
    <b class="text-capitalize"><?= htmlspecialchars($menuV['name']) ?></b>
  </div>

  <div class="card">
    <div class="card-body">
      <div class="row g-4 justify-content-center">

        <div class="col-12 col-sm-6 col-md-4">
          <div class="box style-dark dark-1">
            <i class="bi bi-cash-coin icon"></i>
            <h5>Ventas mes</h5>
            <p class="number">4,321</p>
            <p class="description">Total ventas</p>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-md-4">
          <div class="box style-dark dark-2">
            <i class="bi bi-clock-history icon"></i>
            <h5>Pendientes envíos</h5>
            <p class="number">89</p>
            <p class="description">En proceso de envío</p>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-md-4">
          <div class="box style-dark dark-3">
            <i class="bi bi-truck icon"></i>
            <h5>Enviados</h5>
            <p class="number">567</p>
            <p class="description">Cumplimiento</p>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-md-4">
          <div class="card p-1 shadow">
          <canvas id="effectiveness"></canvas>
          </div>
        </div>

        <div class="col-12 col-sm-12 col-md-8">
          <div class="card p-1 shadow">
          <canvas id="sale_period"></canvas>
          </div>
        </div>

        <div class="col-12 col-sm-12 col-md-6">
          <div class="card p-1 shadow">
          <canvas id="top_visits"></canvas>
          </div>
        </div>

        <div class="col-12 col-sm-12 col-md-6">
          <div class="card p-1 shadow">
          <canvas id="top_sale"></canvas>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>