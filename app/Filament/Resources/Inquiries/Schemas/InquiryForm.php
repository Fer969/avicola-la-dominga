<?php

namespace App\Filament\Resources\Inquiries\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class InquiryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('phone')
                    ->tel(),
                TextInput::make('subject')
                    ->required(),
                Textarea::make('message')
                    ->required()
                    ->columnSpanFull(),
                Select::make('type')
                    ->options(['contact' => 'Contact', 'pqrs' => 'Pqrs', 'quote' => 'Quote'])
                    ->default('contact')
                    ->required(),
                Select::make('status')
                    ->options([
            'pending' => 'Pending',
            'in_review' => 'In review',
            'resolved' => 'Resolved',
            'closed' => 'Closed',
        ])
                    ->default('pending')
                    ->required(),
            ]);
    }
}
