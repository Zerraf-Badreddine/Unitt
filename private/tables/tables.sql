-- Active: 1734709190210@@35.234.125.76@3306@unitt_db
CREATE TABLE
    POST (
        ID INT PRIMARY KEY AUTO_INCREMENT,
        Title VARCHAR(255) NOT NULL,
        TextContent TEXT,
        VoteCount INT DEFAULT 0,
        UploadTime DATETIME NOT NULL,
        UpdateTime DATETIME,
        Owner INT NOT NULL,
        FOREIGN KEY (Owner) REFERENCES USER (USERID) ON DELETE CASCADE
    );

--making the post owner nullable temporarly while the others are finish working on the user's backend
ALTER TABLE POST MODIFY COLUMN Owner INT NULL;

CREATE TABLE
    POST_COMMENT (
        ID INT PRIMARY KEY AUTO_INCREMENT,
        Content TEXT NOT NULL,
        VoteCount INT DEFAULT 0,
        UploadTime DATETIME NOT NULL,
        UpdateTime DATETIME,
        PostID INT NOT NULL,
        FOREIGN KEY (PostID) REFERENCES POST (ID) ON DELETE CASCADE
    );

CREATE TABLE
    REPLY (
        ID INT PRIMARY KEY AUTO_INCREMENT,
        Content TEXT NOT NULL,
        VoteCount INT DEFAULT 0,
        UploadTime DATETIME NOT NULL,
        UpdateTime DATETIME,
        CommentID INT NOT NULL,
        FOREIGN KEY (CommentID) REFERENCES POST_COMMENT (ID) ON DELETE CASCADE
    );

CREATE TABLE
    POST_IMAGE (
        ID INT PRIMARY KEY AUTO_INCREMENT,
        File BLOB NOT NULL,
        PostID INT NOT NULL,
        FOREIGN KEY (PostID) REFERENCES POST (ID) ON DELETE CASCADE
    );

CREATE TABLE
    POST_LINK (
        ID INT PRIMARY KEY AUTO_INCREMENT,
        URL VARCHAR(2083) NOT NULL,
        PostID INT NOT NULL,
        FOREIGN KEY (PostID) REFERENCES POST (ID) ON DELETE CASCADE
    );

CREATE TABLE
    TAG (
        ID INT PRIMARY KEY AUTO_INCREMENT,
        Name VARCHAR(50) NOT NULL UNIQUE
    );

CREATE TABLE
    POST_TAG (
        PostID INT NOT NULL,
        TagID INT NOT NULL,
        PRIMARY KEY (PostID, TagID),
        FOREIGN KEY (PostID) REFERENCES POST (ID) ON DELETE CASCADE,
        FOREIGN KEY (TagID) REFERENCES TAG (ID) ON DELETE CASCADE
    );

--will use join statements later due to complications with foreign keys for the VotedOnID
CREATE TABLE
    VOTE (
        ID INT PRIMARY KEY AUTO_INCREMENT,
        Type ENUM ('Post', 'Comment', 'Reply') NOT NULL,
        Value INT NOT NULL CHECK (Value IN (1, -1)),
        VotedOnID INT NOT NULL,
        Owner INT NOT NULL,
        FOREIGN KEY (Owner) REFERENCES USER (USERID) ON DELETE CASCADE
    );

CREATE TABLE
    NOTIFICATIONS (
        ID INT PRIMARY KEY AUTO_INCREMENT,
        Type ENUM ('validate upload', 'comment', 'reply', 'report') NOT NULL,
        Receiver INT NOT NULL,
        Sender INT NOT NULL,
        NotificationLink VARCHAR(2083),
        FOREIGN KEY (Receiver) REFERENCES USER (USERID) ON DELETE CASCADE,
        FOREIGN KEY (Sender) REFERENCES USER (USERID) ON DELETE CASCADE
    );
