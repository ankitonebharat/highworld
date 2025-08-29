<div class="card mt-3 rest-part">
    <div class="card-header">
        <div class="d-flex gap-2">
            <i class="fi fi-sr-user"></i>
            <h3 class="mb-0">{{ translate('product_sustainability') }}</h3>
        </div>
    </div>
    <div class="card-body">
        <div class="row gy-4 align-items-end">
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="form-group">
                    <label class="form-label">
                        {{ translate('energy_efficiency') }}
                        <span class="input-required-icon">*</span>
                        <span class="tooltip-icon cursor-pointer" data-bs-toggle="tooltip"
                              aria-label="{{ translate('Energy efficiency') }}"
                              data-bs-title="{{ translate('Energy efficiency') }}"
                        >
                        </span>
                    </label>
                    <input type="text" 
                           placeholder="{{ translate('energy_efficiency') }}" name="energy_efficiency"
                           value="{{ $product->energy_efficiency }}" class="form-control">
                </div>
            </div>
            <div class="col-md-6 col-lg-4 col-xl-3" id="minimum_order_qty">
                <div class="form-group">
                    <label class="form-label" for="minimum_order_qty">
                        {{ translate('recyclability') }}
                        <span class="input-required-icon">*</span>
                        <span class="tooltip-icon cursor-pointer" data-bs-toggle="tooltip"
                              aria-label="{{ translate('recyclability') }}."
                              data-bs-title="{{ translate('recyclability') }}."
                        >
                            <i class="fi fi-sr-info"></i>
                        </span>
                    </label>
                    <input type="text"
                           placeholder="{{ translate('recyclability') }}" name="recyclability"
                           value="{{ $product->recyclability }}" id="recyclability" class="form-control">
                </div>
            </div>
            <div class="col-md-6 col-lg-4 col-xl-3 show-for-physical-product" id="quantity">
                <div class="form-group">
                    <label class="form-label" for="current_stock">
                        {{ translate('lifespan') }}
                        <span class="input-required-icon">*</span>
                        <span class="tooltip-icon cursor-pointer" data-bs-toggle="tooltip"
                              aria-label="{{ translate('lifespan') }}."
                              data-bs-title="{{ translate('lifespan') }}."
                        >
                            <i class="fi fi-sr-info"></i>
                        </span>
                    </label>

                    <input type="text"
                           placeholder="{{ translate('lifespan') }}" name="lifespan" id="lifespan"
                           value="{{ $product->lifespan }}" class="form-control">
                </div>
            </div>
            
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="form-group">
                    <label class="form-label" for="discount">
                        {{ translate('carbon_neutral') }}
                      
                        <span class="input-required-icon">*</span>
                        <span class="tooltip-icon cursor-pointer" data-bs-toggle="tooltip"
                              aria-label="{{ translate('carbon_neutral') }}."
                              data-bs-title="{{ translate('carbon_neutral') }}."
                        >
                        </span>
                    </label>
                    <input type="text"
                           placeholder="{{ translate('carbon_neutral') }}"
                           value="{{ $product->carbon_neutral }}" name="carbon_neutral" id="carbon_neutral" class="form-control">
                </div>
            </div>
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="form-group">
                    <label class="form-label" for="tax">
                        {{ translate('conscious_score') }}
                        <span class="input-required-icon">*</span>
                        <span class="tooltip-icon cursor-pointer" data-bs-toggle="tooltip"
                              aria-label="{{ translate('conscious_score') }}."
                              data-bs-title="{{ translate('conscious_score') }}."
                        >
                        </span>
                    </label>
                    <input type="text" placeholder="{{ translate('conscious_score') }}" 
                    value="{{ $product->conscious_score }}" name="conscious_score"
                     id="conscious_score" class="form-control">
                </div>
            </div>
            
            <div class="col-md-6 col-lg-4 col-xl-3 show-for-physical-product" id="epeat_rating">
                <div class="form-group">
                    <label class="form-label">
                        {{ translate('epeat_rating') }}
                        <span class="input-required-icon">*</span>
                        
                    </label>
                    <input type="text" 
                           placeholder="{{ translate('epeat_rating') }}" name="epeat_rating"
                           value="{{ $product->epeat_rating }}" class="form-control">
                </div>
            </div>

           
        </div>
    </div>
</div>
