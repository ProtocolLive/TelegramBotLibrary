<?php
namespace ProtocolLive\TelegramBotLibrary\TblObjects;
use ProtocolLive\TelegramBotLibrary\TgEnums\TgParseMode;
use ProtocolLive\TelegramBotLibrary\TgObjects\TgCaptionable;

/**
 * @author Protocol Corporation Ltda.
 * @link https://github.com/ProtocolLive/TelegramBotLibrary
 * @link https://core.telegram.org/bots/api#inputmediaphoto
 * @version 2026.11.27.01
 */
final class TblInputMediaPhoto
extends TblMedia{
  public function __construct(
    public string $Media,
    public string|null $Caption = null,
    public TgParseMode|null $ParseMode = null,
    public TblEntities|null $Entities = null,
    public bool $CaptionAbove = false,
    public bool $Spoiler = false
  ){
    TgCaptionable::CheckLimitCaption($Caption);
  }

  public function ToArray():array{
    $param['type'] = 'photo';
    $param['media'] = $this->Media;
    TgCaptionable::Build($this, $param);
    if($this->Spoiler):
      $param['has_spoiler'] = true;
    endif;
    return $param;
  }
}