<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\SettingResource\Pages;
use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SettingResource extends Resource
{
    protected static ?string $model = Setting::class;
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationGroup = 'System';
    protected static ?int $navigationSort = 5;
    protected static ?string $recordTitleAttribute = 'key';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Grid::make(2)->schema([
                Forms\Components\TextInput::make('key')->required()->disabled(fn (string $context) => $context === 'edit'),
                Forms\Components\Select::make('group')->options([
                    'general' => 'General',
                    'payment' => 'Payment',
                    'email' => 'Email',
                    'social' => 'Social',
                ])->required()->default('general'),
            ]),
            Forms\Components\Select::make('type')->options([
                'text' => 'Text',
                'textarea' => 'Textarea',
                'image' => 'Image',
                'boolean' => 'Boolean',
                'number' => 'Number',
            ])->default('text')->required()->live(),
            Forms\Components\Textarea::make('value')->visible(fn ($get) => $get('type') === 'textarea')->rows(4),
            Forms\Components\TextInput::make('value')->visible(fn ($get) => in_array($get('type'), ['text', 'number'])),
            Forms\Components\FileUpload::make('value')->image()->directory('settings')->disk('public')->visible(fn ($get) => $get('type') === 'image'),
            Forms\Components\Toggle::make('value')->visible(fn ($get) => $get('type') === 'boolean'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('group')
            ->columns([
                Tables\Columns\TextColumn::make('key')->searchable()->sortable()->weight('semibold')->fontFamily('mono'),
                Tables\Columns\TextColumn::make('value')->limit(50)->wrap(),
                Tables\Columns\TextColumn::make('group')->badge(),
                Tables\Columns\TextColumn::make('type')->badge()->color('gray'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('group')->options([
                    'general' => 'General',
                    'payment' => 'Payment',
                    'email' => 'Email',
                    'social' => 'Social',
                ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSettings::route('/'),
            'create' => Pages\CreateSetting::route('/create'),
            'edit' => Pages\EditSetting::route('/{record}/edit'),
        ];
    }
}
