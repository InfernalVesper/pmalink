<form id="pmalink-config-form" action="" method="POST">
  <div class="row">
    <div class="col-xs-12 col-md-8 col-lg-6">
      <div class="box box-primary">
        <div class="box-header with-border">
          <h3 class="box-title">phpMyAdmin Link settings</h3>
        </div>
        <div class="box-body">
          <div class="col-xs-12">
            <label class="control-label text-truncate">phpMyAdmin base URL</label>

            <input
              type="text"
              name="phpmyadmin_url"
              id="phpmyadmin_url"
              value="{{ $phpmyadminUrl }}"
              placeholder="https://phpmyadmin.example.com"
              class="form-control"
            />

            <p class="text-muted small">
              No trailing slash. The Databases tab button won't appear for any user until this is set.
              Make sure phpMyAdmin has <code>PMA_ARBITRARY=1</code> enabled (see the extension's docker-compose.yml) -
              the deep link jumps straight to the right database, but users still log in by hand: phpMyAdmin
              removed URL-based username/password prefill in version 4.9.0 (2019) as a security fix, so there's
              no way to skip that step.
            </p>
          </div>
        </div>
        <div class="box-footer">
          {{ csrf_field() }}
          <button type="submit" name="_method" value="PATCH" class="btn btn-primary">Apply Changes</button>
        </div>
      </div>
    </div>
  </div>
</form>
