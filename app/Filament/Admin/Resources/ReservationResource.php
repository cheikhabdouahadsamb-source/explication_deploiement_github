<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\ReservationResource\Pages;
use App\Models\Reservation;
use App\Mail\ReservationConfirmed;
use Illuminate\Support\Facades\Mail;
use Filament\Tables\Actions\Action;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ReservationResource extends Resource
{
    protected static ?string $model = Reservation::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Réservations';

    protected static ?string $modelLabel = 'Réservation';

    protected static ?string $pluralModelLabel = 'Réservations';

    public static function form(Form $form): Form
{
    return $form
        ->schema([

            Forms\Components\Select::make('user_id')
                ->label('Client')
                ->placeholder('Choisir un client')
                ->relationship('user', 'name')
                ->searchable()
                ->preload()
                ->required(),

            Forms\Components\Select::make('room_id')
                ->label('Chambre')
                ->relationship('room', 'number')
                ->searchable()
                ->preload()
                ->required(),

            Forms\Components\DatePicker::make('check_in')
                ->label('Date d’arrivée')
                ->required(),

            Forms\Components\DatePicker::make('check_out')
                ->label('Date de départ')
                ->required(),

            Forms\Components\Select::make('status')
                ->label('Statut')
                ->options([
                    'pending' => 'En attente',
                    'confirmed' => 'Confirmée',
                    'refused' => 'Refusée',
                    'cancelled' => 'Annulée',
                    'completed' => 'Terminée',
                ])
                ->default('pending')
                ->required(),

            Forms\Components\Select::make('payment_method')
                ->label('Mode de paiement')
                ->options([
                    'wave' => 'Wave',
                    'orange_money' => 'Orange Money',
                    'card' => 'Carte bancaire',
                ])
                ->required(),

            Forms\Components\Select::make('payment_status')
                ->label('Statut du paiement')
                ->options([
                    'pending' => 'En attente',
                    'paid' => 'Payé',
                    'failed' => 'Échoué',
                ])
                ->default('pending')
                ->required(),

        ]);
}

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                TextColumn::make('user.name')
                    ->label('Client')
                    ->searchable(),

                TextColumn::make('room.number')
                    ->label('Chambre')
                    ->searchable(),

                TextColumn::make('check_in')
                    ->label('Arrivée')
                    ->date(),

                TextColumn::make('check_out')
                    ->label('Départ')
                    ->date(),

                TextColumn::make('status')
                    ->label('Statut')
                    ->badge(),

            ])

            ->actions([
                Action::make('confirm')
                    ->label('Confirmer')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $record->update([
                            'status' => 'confirmed',
                        ]);
                    }),

                Action::make('refuse')
                    ->label('Refuser')
                    ->icon('heroicon-o-x-mark')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $record->update([
                            'status' => 'refused',
                        ]);
                    }),

                Action::make('cancel')
                    ->label('Annuler')
                    ->icon('heroicon-o-x-circle')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $record->update([
                            'status' => 'cancelled',
                        ]);
                    }),

                Action::make('complete')
                    ->label('Terminer')
                    ->icon('heroicon-o-check-circle')
                    ->color('info')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $record->update([
                            'status' => 'completed',
                        ]);
                    }),

                Action::make('confirm')
                    ->label('Confirmer')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function ($record) {

                        $record->update([
                            'status' => 'confirmed',
                        ]);

                        $record->load('user');

                        Mail::to($record->user->email)
                            ->send(
                                new ReservationConfirmed($record)
                            );
                    }),

            ])

            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReservations::route('/'),
            'create' => Pages\CreateReservation::route('/create'),
            'edit' => Pages\EditReservation::route('/{record}/edit'),
        ];
    }
}