<?php
namespace ProtocolLive\TelegramBotLibrary\TgEnums;

/**
 * @author Protocol Corporation Ltda.
 * @link https://github.com/ProtocolLive/TelegramBotLibrary
 * @version 2026.11.28.00
 */
enum TgPaidMediaType:string{
  case Preview = 'preview';
  case Photo = 'photo';
  case Video = 'video';
  case PhotoLive = 'live_photo';
}