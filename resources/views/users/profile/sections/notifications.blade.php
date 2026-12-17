<div>
    <div class="col-12">
        <h2>{{ __('Notifications') }}</h2>
        <p class="text-muted">{{ __('Control which emails you receive from us') }}</p>
    </div>
    <div class="col-12">
        <div class="card shadow-soft my-3">
            <form action="{{ $section->editUrl() }}" method="POST">
                <div class="card-body d-flex flex-column gap-3">
                    @method('PUT')
                    @csrf
                    <div class="d-flex flex-column">
                        <div class="form-check form-switch">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="account_notifications"
                                id="account_notifications"
                                checked
                                disabled
                            />
                            <label class="form-check-label" for="account_notifications">
                                {{ __('Account notifications') }}
                            </label>
                        </div>
                        <div class="form-text">
                            {{ __('Security alerts, activity on your content, and subscription updates. These emails are required for the service to work.') }}
                        </div>
                    </div>
                    <div class="d-flex flex-column">
                        <div class="form-check form-switch">
                            <input type="hidden" value="0" name="marketing_notifications" />
                            <input
                                class="form-check-input"
                                type="checkbox"
                                id="marketing_notifications"
                                value="1"
                                name="marketing_notifications"
                                @checked(old('marketing_notifications', $user->accepts_marketing))
                            />
                            <label class="form-check-label" for="marketing_notifications">
                                {{ __('Marketing notifications') }}
                            </label>
                        </div>
                        <div class="form-text">
                            {{ __('Product news, updates, and special offers') }}
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex flex-column flex-sm-row justify-content-end gap-2">
                    <button type="submit" class="btn btn-primary d-flex align-items-center gap-2">
                        <i class="fa-solid fa-user-edit"></i>
                        <span>{{ __('Update Notification Settings') }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
