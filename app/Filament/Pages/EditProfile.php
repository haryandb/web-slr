<?php

namespace App\Filament\Pages;

use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Pages\Auth\EditProfile as BaseEditProfile;
use Illuminate\Support\Facades\Hash;

class EditProfile extends BaseEditProfile
{
    protected function getFormModel(): string
    {
        return $this->getUser()::class;
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Profil')
                    ->schema([
                        $this->getNameFormComponent(),
                        $this->getEmailFormComponent(),
                    ]),
                Section::make('Ganti Kata Sandi')
                    ->schema([
                        $this->getPasswordFormComponent(),
                        $this->getPasswordConfirmationFormComponent(),
                    ]),
            ]);
    }

    protected function getPasswordFormComponent(): \Filament\Forms\Components\Component
    {
        return TextInput::make('password')
            ->label('Kata Sandi Baru')
            ->password()
            ->dehydrateStateUsing(fn ($state) => Hash::make($state))
            ->dehydrated(fn ($state) => filled($state))
            ->confirmed();
    }

    protected function getPasswordConfirmationFormComponent(): \Filament\Forms\Components\Component
    {
        return TextInput::make('password_confirmation')
            ->label('Konfirmasi Kata Sandi Baru')
            ->password()
            ->dehydrated(false);
    }
}
