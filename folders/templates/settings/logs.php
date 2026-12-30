<?php
/**
 * Logs tab (Free version): a locked preview of the Pro Activity Log.
 *
 * @package Folders
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
$active_tab  = apply_filters( 'folders_active_tab', 'general-settings' );
$upgrade_url = \Folders\Admin\License::get_pro_url();

// Static sample rows; nothing here is read from or saved to the database.
$sample_rows = array(
    array( 'Deshanki21', 'Page', 'deleted', 'Folderxyz', 'Folder was deleted', '2023-08-15 23:40' ),
    array( 'Deshanki21', 'Page', 'deleted', 'Folderxyz', 'Folder was deleted', '2023-08-15 23:40' ),
    array( 'Deshanki21', 'Page', 'deleted', 'Folderxyz', 'Folder was deleted', '2023-08-15 23:40' ),
    array( 'Deshanki21', 'Media', 'edited', 'profile.png', 'Media "profile.png" has been edited', '2023-08-15 23:40' ),
    array( 'Deshanki21', 'Page', 'deleted', 'Folderxyz', 'Folder was deleted', '2023-08-15 23:40' ),
    array( 'Deshanki21', 'Media', 'edited', 'img.gif', 'Media "img.gif" has been edited', '2023-08-15 23:40' ),
    array( 'Deshanki21', 'Media', 'added', 'img.jpeg', 'New media has been added', '2023-08-15 23:40' ),
);
$activity_labels = array(
    'deleted' => esc_html__( 'Deleted', 'folders' ),
    'edited'  => esc_html__( 'Edited', 'folders' ),
    'added'   => esc_html__( 'Added', 'folders' ),
);
?>
<style>
    #logs .folders-logs-locked__static { pointer-events: none; user-select: none; }
    #logs .folders-logs-locked { position: relative; overflow: hidden; border-radius: 8px; min-height: 440px; }
    #logs .folders-logs-locked__preview { filter: blur(3px); opacity: .55; pointer-events: none; user-select: none; }
    #logs .folders-logs-locked__head { display: flex; flex-wrap: wrap; align-items: flex-start; justify-content: space-between; gap: 12px; margin-bottom: 16px; }
    #logs .folders-logs-locked__toggle { display: flex; align-items: flex-start; gap: 8px; flex: 1 1 280px; min-width: 0; }
    #logs .folders-logs-locked__switch { position: relative; flex: none; width: 36px; height: 20px; margin-top: 4px; border-radius: 10px; background: #2a9d8f; }
    #logs .folders-logs-locked__switch:after { content: ""; position: absolute; top: 2px; left: 18px; width: 16px; height: 16px; border-radius: 50%; background: #fff; }
    #logs .folders-logs-locked__title { font-size: 16px; line-height: 1.5; color: #181d27; }
    #logs .folders-logs-locked__desc { font-size: 14px; line-height: 1.5; color: #717680; }
    #logs .folders-logs-locked__keep { display: flex; align-items: center; gap: 12px; font-size: 16px; color: #181d27; white-space: nowrap; }
    #logs .folders-logs-locked__select { display: inline-flex; align-items: center; justify-content: space-between; gap: 12px; min-width: 100px; height: 40px; padding: 0 12px; border: 1px solid #d5d7da; border-radius: 8px; background: #fff; font-size: 14px; color: #181d27; }
    #logs .folders-logs-locked__bar { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; padding: 12px; margin-bottom: 16px; border: 1px solid #e9eaeb; border-radius: 8px; background: rgba(245,245,245,.6); }
    #logs .folders-logs-locked__field { display: flex; align-items: center; gap: 10px; flex: 1 1 220px; min-width: 0; height: 40px; padding: 0 12px; border: 1px solid #d5d7da; border-radius: 8px; background: #fff; font-size: 14px; color: #717680; white-space: nowrap; overflow: hidden; }
    #logs .folders-logs-locked__btn { display: inline-flex; align-items: center; gap: 8px; height: 40px; padding: 0 16px; border: 1px solid #d5d7da; border-radius: 8px; background: #fff; font-size: 14px; color: #181d27; white-space: nowrap; }
    #logs .folders-logs-locked__btn.is-primary { border-color: #ce136d; background: #ce136d; color: #fff; padding: 0 20px; }
    #logs .folders-logs-locked table { width: 100%; border-collapse: collapse; text-align: left; font-size: 14px; border: 1px solid #e9eaeb; border-radius: 8px; }
    #logs .folders-logs-locked th { padding: 12px; background: #f5f5f5; color: #717680; font-size: 12px; font-weight: 600; text-transform: uppercase; }
    #logs .folders-logs-locked td { padding: 12px; border-top: 1px solid #e9eaeb; color: #414651; vertical-align: top; }
    #logs .folders-logs-locked__type { display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 12px; font-weight: 500; background: #eff6ff; color: #1d4ed8; }
    #logs .folders-logs-locked__type.is-media { background: #fffbeb; color: #b45309; }
    #logs .folders-logs-locked__act { font-weight: 500; }
    #logs .folders-logs-locked__act.is-deleted { color: #dc2626; }
    #logs .folders-logs-locked__act.is-edited { color: #1d4ed8; }
    #logs .folders-logs-locked__act.is-added { color: #15803d; }
    #logs .folders-logs-locked__cta { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 16px; padding: 16px; text-align: center; background: linear-gradient(to bottom, rgba(255,255,255,.2), rgba(255,255,255,.85)); }
    #logs .folders-logs-locked__text { max-width: 360px; margin: 0; font-size: 16px; font-weight: 600; line-height: 1.5; color: #181d27; }
    #logs .folders-logs-locked__upgrade { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; border-radius: 8px; background: #ce136d; color: #fff; font-size: 16px; font-weight: 600; text-decoration: none; }
    #logs .folders-logs-locked__upgrade:hover, #logs .folders-logs-locked__upgrade:focus { background: #a80050; color: #fff; }
    #logs .folders-logs-locked__upgrade img { width: 20px; height: 20px; }
    @media (max-width: 767px) {
        #logs .folders-logs-locked__preview .is-optional { display: none; }
    }
</style>
<div id="logs" class="folders-tab <?php echo esc_attr( 'logs' === $active_tab ? 'active' : '' ); ?>">
    <div class="folders-logs-locked__static" aria-hidden="true">
        <div class="folders-logs-locked__head">
            <div class="folders-logs-locked__toggle">
                <span class="folders-logs-locked__switch"></span>
                <span>
                    <span class="folders-logs-locked__title"><?php esc_html_e( 'Activity Log', 'folders' ); ?></span><br>
                    <span class="folders-logs-locked__desc"><?php esc_html_e( 'When logs are turned on, you can see all the activities performed by all users on folders and their items.', 'folders' ); ?></span>
                </span>
            </div>
            <div class="folders-logs-locked__keep">
                <span><?php esc_html_e( 'Keep Logs For', 'folders' ); ?></span>
                <span class="folders-logs-locked__select"><?php esc_html_e( '30 days', 'folders' ); ?> <svg width="14" height="14" viewBox="0 0 20 20" fill="none"><path d="M5 7.5l5 5 5-5" stroke="currentColor" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
            </div>
        </div>
    </div>
    <div class="folders-logs-locked">
        <div class="folders-logs-locked__preview" aria-hidden="true">
            <div class="folders-logs-locked__bar">
                <div class="folders-logs-locked__field">
                    <svg width="16" height="16" viewBox="0 0 20 20" fill="none"><path d="M17.5 17.5L14.583 14.583M16.667 9.167a7.5 7.5 0 11-15 0 7.5 7.5 0 0115 0z" stroke="currentColor" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <?php esc_html_e( 'Search by folder or item name', 'folders' ); ?>
                </div>
                <span class="folders-logs-locked__btn"><svg width="16" height="16" viewBox="0 0 20 20" fill="none"><path d="M2.5 5h15M5 10h10M8 15h4" stroke="currentColor" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"/></svg><?php esc_html_e( 'Filters', 'folders' ); ?></span>
                <span class="folders-logs-locked__btn is-primary"><?php esc_html_e( 'Search', 'folders' ); ?></span>
                <span class="folders-logs-locked__btn"><?php esc_html_e( 'Export as CSV', 'folders' ); ?></span>
            </div>
            <table>
                <thead>
                    <tr>
                        <th><?php esc_html_e( 'User', 'folders' ); ?></th>
                        <th><?php esc_html_e( 'Type', 'folders' ); ?></th>
                        <th><?php esc_html_e( 'Activity', 'folders' ); ?></th>
                        <th class="is-optional"><?php esc_html_e( 'Performed On', 'folders' ); ?></th>
                        <th class="is-optional"><?php esc_html_e( 'Description', 'folders' ); ?></th>
                        <th class="is-optional"><?php esc_html_e( 'Date', 'folders' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( $sample_rows as $row ) { ?>
                        <tr>
                            <td><?php echo esc_html( $row[0] ); ?></td>
                            <td><span class="folders-logs-locked__type <?php echo 'Media' === $row[1] ? 'is-media' : ''; ?>"><?php echo esc_html( $row[1] ); ?></span></td>
                            <td><span class="folders-logs-locked__act is-<?php echo esc_attr( $row[2] ); ?>"><?php echo esc_html( $activity_labels[ $row[2] ] ); ?></span></td>
                            <td class="is-optional"><?php echo esc_html( $row[3] ); ?></td>
                            <td class="is-optional"><?php echo esc_html( $row[4] ); ?></td>
                            <td class="is-optional"><?php echo esc_html( $row[5] ); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <div class="folders-logs-locked__cta">
            <svg width="64" height="64" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M20 28v-8a12 12 0 0 1 24 0v8" stroke="#9ca3af" stroke-width="5" stroke-linecap="round"/>
                <rect x="10" y="26" width="44" height="34" rx="6" fill="#f5a623"/>
                <circle cx="32" cy="41" r="4" fill="#b45309"/>
                <rect x="30" y="43" width="4" height="9" rx="2" fill="#b45309"/>
            </svg>
            <p class="folders-logs-locked__text"><?php esc_html_e( 'Keep track of all activities performed on any Folder, Media, Post, Page, or Plugin', 'folders' ); ?></p>
            <a href="<?php echo esc_url( $upgrade_url ); ?>" class="folders-logs-locked__upgrade">
                <img src="<?php echo esc_url( FOLDERS_IMAGE_URL . 'settings/pro-crown.svg' ); ?>" alt="">
                <?php esc_html_e( 'Upgrade to Pro', 'folders' ); ?>
            </a>
        </div>
    </div>
</div>
