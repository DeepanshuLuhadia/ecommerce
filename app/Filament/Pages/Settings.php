<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Notifications\Notification;

class Settings extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string $view = 'filament.pages.settings';

    public ?array $data = [];

    public function mount(): void
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        $this->form->fill($settings);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Delivery Settings')
                    ->schema([
                        Select::make('delivery_mode')
                            ->label('Delivery Mode')
                            ->options([
                                'manual' => 'Manual',
                                'app' => 'App (Shiprocket)',
                            ])
                            ->required()
                            ->live(),
                        
                        Section::make('Shiprocket Configuration')
                            ->schema([
                                TextInput::make('shiprocket_email')
                                    ->label('Shiprocket Email')
                                    ->email()
                                    ->required(fn ($get) => $get('delivery_mode') === 'app'),
                                TextInput::make('shiprocket_password')
                                    ->label('Shiprocket Password')
                                    ->password()
                                    ->required(fn ($get) => $get('delivery_mode') === 'app'),
                                TextInput::make('shiprocket_pickup_pincode')
                                    ->label('Pickup Pincode')
                                    ->numeric()
                                    ->required(fn ($get) => $get('delivery_mode') === 'app'),
                                TextInput::make('shiprocket_pickup_location')
                                    ->label('Pickup Location Name')
                                    ->default('Primary')
                                    ->helperText('The nickname of the pickup location added in your Shiprocket panel.')
                                    ->required(fn ($get) => $get('delivery_mode') === 'app'),
                                Toggle::make('shiprocket_active')
                                    ->label('Activate Shiprocket Tracking')
                                    ->default(false),
                            ])
                            ->visible(fn ($get) => $get('delivery_mode') === 'app'),
                    ]),

                Section::make('Payment Settings')
                    ->schema([
                        Section::make('Razorpay Configuration')
                            ->description('Configure Razorpay payment gateway. If not configured, system will use default .env settings.')
                            ->schema([
                                Toggle::make('razorpay_use_admin_config')
                                    ->label('Use Admin Panel Configuration')
                                    ->helperText('Enable this to override .env Razorpay settings with admin panel configuration.')
                                    ->default(false)
                                    ->live(),
                                
                                TextInput::make('razorpay_key')
                                    ->label('Razorpay Key ID')
                                    ->helperText('Your Razorpay API Key ID')
                                    ->required(fn ($get) => $get('razorpay_use_admin_config'))
                                    ->visible(fn ($get) => $get('razorpay_use_admin_config')),
                                
                                TextInput::make('razorpay_secret')
                                    ->label('Razorpay Secret Key')
                                    ->password()
                                    ->helperText('Your Razorpay API Secret Key')
                                    ->required(fn ($get) => $get('razorpay_use_admin_config'))
                                    ->visible(fn ($get) => $get('razorpay_use_admin_config')),
                                
                                Toggle::make('razorpay_test_mode')
                                    ->label('Test Mode')
                                    ->helperText('Enable test mode for testing payments without actual transactions.')
                                    ->default(true)
                                    ->visible(fn ($get) => $get('razorpay_use_admin_config')),
                            ]),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach ($data as $key => $value) {
            Setting::set($key, $value);
        }

        Notification::make()
            ->title('Settings saved successfully')
            ->success()
            ->send();
    }

    public function testShiprocketConnection(\App\Services\ShiprocketService $shiprocketService): void
    {
        $result = $shiprocketService->testConnection();

        if ($result['success']) {
            Notification::make()
                ->title($result['message'])
                ->success()
                ->send();
        } else {
            Notification::make()
                ->title('Connection Failed')
                ->body($result['message'])
                ->danger()
                ->send();
        }
    }

    public function testRazorpayConnection(\App\Services\RazorpayService $razorpayService): void
    {
        $result = $razorpayService->testConnection();

        if ($result['success']) {
            Notification::make()
                ->title($result['message'])
                ->success()
                ->send();
        } else {
            Notification::make()
                ->title('Connection Failed')
                ->body($result['message'])
                ->danger()
                ->send();
        }
    }
}
